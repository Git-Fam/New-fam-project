#!/usr/bin/env python3
"""LPの「迷ったときに読む記事」枠を、ブログ(blog.shigopita.jp)の記事から作り直す。

使い方（しごピタLP フォルダで実行）:
  python3 tools/update_related.py 05mayoi                 # タグ mayoi の新着記事を最大6件
  python3 tools/update_related.py 05mayoi --tag mayoi --limit 6
  python3 tools/update_related.py 05mayoi --slugs a,b,c   # 記事を手で指定（この順で並ぶ）

index.html の <!-- related:start --> と <!-- related:end --> の間だけを書き換える。
記事が1件も取れなければ何も変えない。
"""
import argparse, datetime, html, json, re, sys, urllib.parse, urllib.request
from pathlib import Path

API = "https://blog.shigopita.jp/wp-json/wp/v2"
START, END = "<!-- related:start -->", "<!-- related:end -->"
UTM = {"05mayoi": "lp05", "04mikeiken": "lp04", "03type16": "lp_types", "02tekishoku": "lp02", "01about": "lp"}


def get(path, **params):
    url = f"{API}/{path}?" + urllib.parse.urlencode(params)
    req = urllib.request.Request(url, headers={"User-Agent": "shigopita-lp-builder"})
    with urllib.request.urlopen(req, timeout=20) as r:
        return json.load(r)


def strip_tags(s):
    return html.unescape(re.sub(r"<[^>]+>", "", s)).strip()


def build(posts, cats, utm_source, more_url):
    items = []
    for p in posts:
        link = p["link"] + ("&" if "?" in p["link"] else "?") + f"utm_source={utm_source}&utm_content=reads"
        cat = cats.get((p.get("categories") or [None])[0], "")
        title = strip_tags(p["title"]["rendered"])
        excerpt = strip_tags(p["excerpt"]["rendered"])
        chip = f'<span class="from">{html.escape(cat)}</span>' if cat else ""
        items.append(
            f'        <li><a class="rd" href="{html.escape(link)}" data-read="reads">{chip}'
            f'<h3>{html.escape(title)}</h3><p>{html.escape(excerpt)}</p>'
            f'<span class="go">記事を読む</span></a></li>'
        )
    return (
        f"{START}\n      <ul class=\"reads\">\n" + "\n".join(items) + "\n      </ul>\n"
        f'      <a class="reads-more" href="{html.escape(more_url)}">ブログの記事をもっと見る</a>\n      {END}'
    )


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("lp")
    ap.add_argument("--tag", default="mayoi")
    ap.add_argument("--slugs")
    ap.add_argument("--limit", type=int, default=6)
    a = ap.parse_args()

    root = Path(__file__).resolve().parent.parent / a.lp
    index = root / "index.html"
    src = index.read_text(encoding="utf-8")
    if START not in src or END not in src:
        sys.exit(f"{index} に {START} / {END} がありません")

    fields = "id,slug,link,title,excerpt,categories"
    more_url = "https://blog.shigopita.jp/"
    if a.slugs:
        slugs = [s.strip() for s in a.slugs.split(",") if s.strip()]
        found = {p["slug"]: p for p in get("posts", slug=",".join(slugs), per_page=100, _fields=fields)}
        posts = [found[s] for s in slugs if s in found]
        missing = [s for s in slugs if s not in found]
        if missing:
            print("見つからない記事:", ", ".join(missing))
    else:
        tags = get("tags", slug=a.tag, _fields="id,link")
        if not tags:
            sys.exit(f"ブログにタグ「{a.tag}」がありません。何も変えていません。")
        more_url = tags[0]["link"]
        posts = get("posts", tags=tags[0]["id"], per_page=a.limit, orderby="date", order="desc", _fields=fields)

    if not posts:
        sys.exit("記事が0件でした。何も変えていません。")

    cats = {c["id"]: c["name"] for c in get("categories", per_page=100, _fields="id,name")}
    block = build(posts, cats, UTM.get(a.lp, a.lp), more_url)
    new = re.sub(re.escape(START) + r".*?" + re.escape(END), lambda m: block, src, flags=re.S)
    if new == src:
        print("変更なし")
        return
    index.write_text(new, encoding="utf-8")

    sm = root / "sitemap.xml"
    if sm.exists():
        today = datetime.date.today().isoformat()
        sm.write_text(re.sub(r"<lastmod>[^<]*</lastmod>", f"<lastmod>{today}</lastmod>", sm.read_text(encoding="utf-8")), encoding="utf-8")
    print(f"{len(posts)}件を書き込みました: {index}")
    for p in posts:
        print(" -", strip_tags(p["title"]["rendered"]))


if __name__ == "__main__":
    main()

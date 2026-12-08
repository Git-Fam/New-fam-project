<?php
session_start();
$mode = 'input';

// メッセージ
// $errmessageType = array();
$errmessageRegion = array();
$errmessageOccupation = array();
$errmessageName = array();
$errmessageNameKana = array();
$errmessageSex = array();
$errmessageAge = array();
$errmessageTell = array();
$errmessageEmail = array();
$errmessageMotive = array();
$errmessagePr = array();
$errmessageMotive = array();
// エラー
// $errmessageRedType = array();
$errmessageRedRegion = array();
$errmessageRedOccupation = array();
$errmessageRedName = array();
$errmessageRedNameKana = array();
$errmessageRedSex = array();
$errmessageRedAge = array();
$errmessageRedTell = array();
$errmessageRedEmail = array();
$errmessageRedMotive = array();
$errmessageRedPr = array();

if (isset($_POST['back']) && $_POST['back']) {
    // 何もしない
} else if (isset($_POST['confirm']) && $_POST['confirm']) {
    // 応募種別
    // if( !$_POST['type']){
    //     $errmessageType[] = "入力必須項目です";
    //     $errmessageRedType[] = ' style="color: red;" ';
    // }
    // $_SESSION['type'] = htmlspecialchars($_POST['type'], ENT_QUOTES);

    // 応募地域
    if (!$_POST['region']) {
        $errmessageRegion[] = "入力必須項目です";
        $errmessageRedRegion[] = ' style="color: red;" ';
    }
    $_SESSION['region'] = htmlspecialchars($_POST['region'], ENT_QUOTES);

    // 希望職種
    if (!$_POST['occupation']) {
        $errmessageOccupation[] = "入力必須項目です";
        $errmessageRedOccupation[] = ' style="color: red;" ';
    }
    $_SESSION['occupation'] = htmlspecialchars($_POST['occupation'], ENT_QUOTES);

    // 名前
    if (!isset($_POST['name']) || $_POST['name'] === '') {
        $errmessageName[] = '入力必須項目です';
        $errmessageRedName = 'style="color: red;"';
    } else if (mb_strlen($_POST['name']) > 50) {
        $errmessageName[] = '50文字以内にしてください';
        $errmessageRedName = 'style="color: red;"';
    }
    $_SESSION['name'] = isset($_POST['name']) ? htmlspecialchars($_POST['name'], ENT_QUOTES) : '';


    // 名前カナ
    if (!isset($_POST['namekana']) || $_POST['namekana'] === '') {
        $errmessageNameKana[] = '入力必須項目です';
        $errmessageRedNameKana = 'style="color: red;"';
    } else if (!preg_match('/^[ァ-ヶー]+$/u', $_POST['namekana'])) {
        $errmessageNameKana[] = 'カタカナのみ入力してください';
        $errmessageRedNameKana = 'style="color: red;"';
    } else if (mb_strlen($_POST['namekana']) > 50) {
        $errmessageNameKana[] = '50文字以内にしてください';
        $errmessageRedNameKana = 'style="color: red;"';
    }
    $_SESSION['namekana'] = isset($_POST['namekana']) ? htmlspecialchars($_POST['namekana'], ENT_QUOTES) : '';


    // 性別
    if (!$_POST['sex']) {
        $errmessageSex[] = "入力必須項目です";
        $errmessageRedSex[] = ' style="color: red;" ';
    }
    $_SESSION['sex'] = htmlspecialchars($_POST['sex'], ENT_QUOTES);

    // 年齢
    if (!isset($_POST['age']) || $_POST['age'] === '') {
        $errmessageAge[] = '入力必須項目です';
        $errmessageRedAge = 'style="color: red;"';
    } else if (mb_strlen($_POST['age']) > 50) {
        $errmessageAge[] = '50文字以内にしてください';
        $errmessageRedAge = 'style="color: red;"';
    }
    $_SESSION['age'] = isset($_POST['age']) ? htmlspecialchars($_POST['age'], ENT_QUOTES) : '';

    // メールアドレス
    if (!isset($_POST['email']) || $_POST['email'] === '') {
        $errmessageEmail[] = '入力必須項目です';
        $errmessageRedEmail = 'style="color: red;"';
    } else if (mb_strlen($_POST['email']) > 200) {
        $errmessageEmail[] = '200文字以内にしてください';
        $errmessageRedEmail = 'style="color: red;"';
    } else if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errmessageEmail[] = 'メールアドレスが不正です';
        $errmessageRedEmail[] = ' style="color: red;" ';
    }
    $_SESSION['email'] = isset($_POST['email']) ? htmlspecialchars($_POST['email'], ENT_QUOTES) : '';

    // 電話番号
    if (!$_POST['tell']) {
        $errmessageTell[] = "入力必須項目です";
        $errmessageRedTell[] = 'style="color: red;"';
    }
    $_SESSION['tell'] = htmlspecialchars($_POST['tell'], ENT_QUOTES);

    //志望動機 
    if (!isset($_POST['motive']) || $_POST['motive'] === '') {
        $errmessageMotive[] = '入力必須項目です';
        $errmessageRedMotive = 'style="color: red;"';
    } else if (mb_strlen($_POST['motive']) > 1000) {
        $errmessageMotive[] = '1000文字以内にしてください';
        $errmessageRedMotive = 'style="color: red;"';
    }
    $_SESSION['motive'] = isset($_POST['motive']) ? htmlspecialchars($_POST['motive'], ENT_QUOTES) : '';

    // 自己PR
    if (!isset($_POST['pr']) || $_POST['pr'] === '') {
        $errmessagePr[] = '入力必須項目です';
        $errmessageRedPr = 'style="color: red;"';
    } else if (mb_strlen($_POST['pr']) > 1000) {
        $errmessagePr[] = '1000文字以内にしてください';
        $errmessageRedPr = 'style="color: red;"';
    }
    $_SESSION['pr'] = isset($_POST['pr']) ? htmlspecialchars($_POST['pr'], ENT_QUOTES) : '';

    if ($errmessageKinds || $errmessageRegion || $errmessageOccupation || $errmessageName || $errmessageNameKana || $errmessageSex  || $errmessageAge || $errmessageTell || $errmessageEmail || $errmessageMessage || $errmessagePr  || $errmessageMotive || $errmessageRedKinds || $errmessageRedRegion || $errmessageRedOccupation || $errmessageRedName || $errmessageRedNameKana || $errmessageRedSex || $errmessageRedAge || $errmessageRedTell || $errmessageRedEmail || $errmessageRedMotive || $errmessageRedPr) {
        $mode = 'input';
    } else {
        $mode = 'confirm';
    }
} else if (isset($_POST['send']) && $_POST['send']) {
    $gomessage = "ご応募を受け付けました。\r\n"
        . "応募地域：" . $_SESSION['region'] . "\r\n"
        // ."応募種別：" . $_SESSION['type'] . "\r\n"
        . "応募職種：" . $_SESSION['occupation'] . "\r\n"
        . "お名前（漢字）：" . $_SESSION['name'] . "\r\n"
        . "お名前（カナ）：" . $_SESSION['namekana'] . "\r\n"
        . "性別：" . $_SESSION['sex'] . "\r\n"
        . "年齢：" . $_SESSION['age'] . "\r\n"
        . "メールアドレス：" . $_SESSION['email'] . "\r\n"
        . "電話番号：" . $_SESSION['tell'] . "\r\n"
        . "志望動機：\r\n"
        . preg_replace("/\r\n|\r|\n/", "\r\n", $_SESSION['motive']) . "\r\n"
        . "自己PR：\r\n"
        . preg_replace("/\r\n|\r|\n/", "\r\n", $_SESSION['pr']) . "\r\n"
        . "※このメールは自動返信です。担当者からのメールをお待ちください。";

    $message = "ご応募を受け付けました。\r\n"
        . "応募地域：" . $_SESSION['region'] . "\r\n"
        // ."応募種別：" . $_SESSION['type'] . "\r\n"
        . "応募職種：" . $_SESSION['occupation'] . "\r\n"
        . "お名前（漢字）：" . $_SESSION['name'] . "\r\n"
        . "お名前（カナ）：" . $_SESSION['namekana'] . "\r\n"
        . "性別：" . $_SESSION['sex'] . "\r\n"
        . "年齢：" . $_SESSION['age'] . "\r\n"
        . "メールアドレス：" . $_SESSION['email'] . "\r\n"
        . "電話番号：" . $_SESSION['tell'] . "\r\n"
        . "志望動機：\r\n"
        . preg_replace("/\r\n|\r|\n/", "\r\n", $_SESSION['motive']) . "\r\n"
        . "自己PR：\r\n"
        . preg_replace("/\r\n|\r|\n/", "\r\n", $_SESSION['pr']) . "\r\n";

    mb_language("ja");
    mb_internal_encoding("UTF-8");
    mb_send_mail($_SESSION['email'], 'ご応募ありがとうございます', $gomessage);
    // メールアドレスを変更する場合はここを変更する
    mb_send_mail('info@wingrow.co.jp', 'ホームページからご応募がありました。', $message);
    $_SESSION = array();
    $mode = 'send';
} else {
    // $_SESSION['type'] = "";
    $_SESSION['region'] = "";
    $_SESSION['occupation'] = "";
    $_SESSION['name'] = "";
    $_SESSION['namekana'] = "";
    $_SESSION['sex'] = "";
    $_SESSION['age'] = "";
    $_SESSION['email'] = "";
    $_SESSION['tell'] = "";
    $_SESSION['motive'] = "";
    $_SESSION['pr'] = "";
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/style.css?ver=1.0.7">

    <!-- ファビコン -->
    <link rel="apple-touch-icon" sizes="180x180" href="imag/favicon_package/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="imag/favicon_package/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="imag/favicon_package/favicon-16x16.png">
    <link rel="manifest" href="imag/favicon_package/site.webmanifest">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="theme-color" content="#ffffff">

    <!-- canonical -->
    <link rel=”canonical” href=”https://wingrow.co.jp” />
    <title>WINGROW|CONTACT</title>
    <!-- タイトル下のテキスト -->
    <meta name="description" content=“社員の成長が会社の成長、従業員満足度の最大化が顧客満足度の最大化を信じ、WINGROWは100年先も成長し続ける企業を目指します。”>
    <!-- ogpタグ -->
    <meta property="og:url" content="wingrow.co.jp">
    <meta property="og:type" content="website">
    <meta property="og:title" content="株式会社Wingrow">
    <meta property="og:description" content="社員の成長が会社の成長、従業員満足度の最大化が顧客満足度の最大化を信じ、WINGROWは100年先も成長し続ける企業を目指します。">
    <meta property="og:site_name" content="株式会社Wingrow">
    <meta property="og:image" content="https://wingrow.co.jp/imag/WIBGROW-logo.png">
    <meta name="format-detection" content="telephone=no">
</head>

<body class="close">
    <!-- トップナビ -->
    <div class="top_nav">
        <div class="top_nav_title closed">
            <h1>WINGROW</h1>
            <p>COMPANY</p>
            <p>HOMESERVICES</p>
        </div>

        <div class="top_log">
            <a href="index.html"><img src="imag/WIBGROW-logo.png" alt="wingrowロゴ"></a>
        </div>
        <div class="openbtn" id="openbtn">
            <span class="open_br"></span>
            <span class="open_br"></span>
            <span class="open_br"></span>
        </div>


        <div class="top_navs" id="top_navs">
            <a href="index.html">
                <p class="sp_br">HOME</p>
            </a>
            <a href="company.html">
                <p>COMPANY</p>
            </a>
            <a href="business.html">
                <p>BUSINESS</p>
            </a>
            <a href="recurite.html">
                <p>RECRUIT</p>
            </a>
            <a href="first_contact.php">
                <p>CONTACT</p>
            </a>
            <a href="privacypolicy.html">
                <p>PRIVACYPOLICY</p>
            </a>
        </div>

        <!-- <a href="https://www.instagram.com/wingrow2017/" class="head__insta" target="_blank" rel="noopener noreferrer">
            <img src="imag/insta.svg" alt="インスタグラムロゴ">
        </a> -->

    </div>

    <!-- ぬるぬる -->
    <div id="luxy">

        <?php if ($mode == 'input') { ?>
            <!-- 入力 -->
            <div class="contact_top">
                <div class="contact_text">
                    <p>ENTRY FORM</p>
                    <div class="contact_br"></div>
                    <!-- <p>採用のエントリーはこちらから。<br>
                        ご応募お待ちしております！</p> -->
                </div>
            </div>
            <form class="contact_form" action="./entry_contact.php" method="post">
                <div class="contact">
                    <table class="contact-table">
                        <tr>
                            <th class="contact-item contact-item_entry">
                                <p <?php if ($errmessageRedRegion) {
                                        echo implode($errmessageRedRegion);
                                    } ?>>応募地域<sup>*</sup></p>
                            </th>
                            <td class="contact-body">
                                <div class="contact-body_kinds-entry-flex">
                                    <label class="radiobutton radiobutton22 radiobutton_entry2">
                                        <input type="radio" name="region" value="札幌" <?php if ($_SESSION['region'] == '札幌') echo 'checked' ?>>
                                        <span>札幌</span>
                                    </label>

                                    <label class="radiobutton radiobutton22">
                                        <input type="radio" name="region" value="東京" <?php if ($_SESSION['region'] == '東京') echo 'checked' ?>>
                                        <span>東京</span>
                                    </label>
                                    <label class="radiobutton radiobutton22">
                                        <input type="radio" name="region" value="大阪" <?php if ($_SESSION['region'] == '大阪') echo 'checked' ?>>
                                        <span>大阪</span>
                                    </label>
                                    <label class="radiobutton radiobutton22">
                                        <input type="radio" name="region" value="福岡" <?php if ($_SESSION['region'] == '福岡') echo 'checked' ?>>
                                        <span>福岡</span>
                                    </label>
                                </div>
                                <?php
                                if ($errmessageRegion) {
                                    echo '<div class="err">';
                                    echo implode($errmessageRegion);
                                    echo '</div>';
                                } ?>
                            </td>
                        </tr>



                        <!-- <tr>
                                        <th class="contact-item contact-item_entry ">
                                            <p  <?php
                                                // if($errmessageRedType) { echo implode($errmessageRedType); } 
                                                ?> >応募種別<sup>*</sup></p></th>
                                          
                                        <td class="contact-body">
                                            <div class="contact-body_kinds-entry-flex">
                                                <label class="radiobutton radiobutton_entry">
                                                    <input type="radio" name="type" value="新卒採用"<?php
                                                                                                // if ($_SESSION['type'] == '新卒採用') echo 'checked' 
                                                                                                ?>>
                                                    <span>新卒採用</span>
                                                </label>
                                                <br>
                                                <label class="radiobutton">
                                                    <input type="radio" name="type" value="中途採用"<?php
                                                                                                // if ($_SESSION['type'] == '中途採用') echo 'checked' 
                                                                                                ?>>
                                                    <span>中途採用</span>
                                                </label>
                                            </div>
                                            <?php
                                            // if ($errmessageType) {
                                            //     echo '<div class="err">';
                                            //     echo implode($errmessageType);
                                            //     echo '</div>';
                                            // }
                                            ?>
                                        </td>
                                    </tr> -->



                        <tr>
                            <th class="contact-item contact-item_entry">
                                <p <?php if ($errmessageRedOccupation) {
                                        echo implode($errmessageRedOccupation);
                                    } ?>>希望職種<sup>*</sup></p>
                            </th>
                            <td class="contact-body contact-body_kinds-entry-flex contact-body_kinds-entry-flex2">
                                <label class="radiobutton radiobutton_entry3">
                                    <input type="radio" name="occupation" value="営業" <?php if ($_SESSION['occupation'] == '営業') echo 'checked' ?>>
                                    <span>営業　　</span>
                                </label>

                                <label class="radiobutton">
                                    <input type="radio" name="occupation" value="人事" <?php if ($_SESSION['occupation'] == '人事') echo 'checked' ?>>
                                    <span>人事　　</span>
                                </label>

                                <label class="radiobutton">
                                    <input type="radio" name="occupation" value="経理総務" <?php if ($_SESSION['occupation'] == '経理総務') echo 'checked' ?>>
                                    <span>経理総務</span>
                                </label>

                                <label class="radiobutton">
                                    <input type="radio" name="occupation" value="営業事務" <?php if ($_SESSION['occupation'] == '営業事務') echo 'checked' ?>>
                                    <span>営業事務</span>
                                </label>

                                <?php
                                if ($errmessageOccupation) {
                                    echo '<div class="err">';
                                    echo implode($errmessageOccupation);
                                    echo '</div>';
                                } ?>
                            </td>
                        </tr>



                        <tr>
                            <th class="contact-item contact-item_entry">
                                <p <?php echo $errmessageRedName; ?>>お名前（漢字）<sup>*</sup></p>
                            </th>
                            <td class="contact-body">
                                <input type="text" name="name" class="form-text" placeholder="例）山田　太郎" value="<?php echo $_SESSION['name']; ?>" />
                                <?php if ($errmessageName) {
                                    echo '<div class="err">';
                                    echo implode($errmessageName);
                                    echo '</div>';
                                } ?>
                            </td>
                        </tr>

                        <tr>
                            <th class="contact-item contact-item_entry">
                                <p <?php echo $errmessageRedNameKana; ?>>お名前（カナ）<sup>*</sup></p>
                            </th>
                            <td class="contact-body">
                                <input type="text" name="namekana" class="form-text" placeholder="例）ヤマダ　タロウ" value="<?php echo $_SESSION['namekana']; ?>" />
                                <?php if ($errmessageNameKana) {
                                    echo '<div class="err">';
                                    echo implode($errmessageNameKana);
                                    echo '</div>';
                                } ?>
                            </td>
                        </tr>

                        <tr>
                            <th class="contact-item contact-item_entry">
                                <p <?php if ($errmessageRedSex) {
                                        echo implode($errmessageRedSex);
                                    } ?>>性別<sup>*</sup></p>
                            </th>
                            <td class="contact-body">
                                <div class="contact-body_kinds-entry-flex">
                                    <label class="radiobutton radiobutton_entry">
                                        <input type="radio" name="sex" value="男性" <?php if ($_SESSION['sex'] == '男性') echo 'checked' ?>>
                                        <span>男性</span>
                                    </label>
                                    <br>
                                    <label class="radiobutton">
                                        <input type="radio" name="sex" value="女性" <?php if ($_SESSION['sex'] == '女性') echo 'checked' ?>>
                                        <span>女性</span>
                                    </label>
                                </div>
                                <?php
                                if ($errmessageSex) {
                                    echo '<div class="err">';
                                    echo implode($errmessageSex);
                                    echo '</div>';
                                } ?>
                            </td>
                        </tr>

                        <tr>
                            <th class="contact-item contact-item_entry">
                                <p <?php echo $errmessageRedAge; ?>>年齢<sup>*</sup></p>
                            </th>
                            <td class="contact-body">
                                <input type="text" name="age" class="form-text" placeholder="例） 20歳" value="<?php echo $_SESSION['age']; ?>" />
                                <?php if ($errmessageAge) {
                                    echo '<div class="err">';
                                    echo implode($errmessageAge);
                                    echo '</div>';
                                } ?>
                            </td>
                        </tr>

                        <tr>
                            <th class="contact-item contact-item_entry">
                                <p <?php echo $errmessageRedEmail; ?>>メールアドレス<sup>*</sup></p>
                            </th>
                            <td class="contact-body">
                                <input type="email" name="email" class="form-text" placeholder="例）info@aaaaaaa.co.jp" value="<?php echo $_SESSION['email'] ?>" />
                                <?php if ($errmessageEmail) {
                                    echo '<div class="err">';
                                    echo implode($errmessageEmail);
                                    echo '</div>';
                                } ?>
                            </td>
                        </tr>
                        <tr>
                            <th class="contact-item contact-item_entry">
                                <p <?php if ($errmessageRedTell) {
                                        echo implode($errmessageRedTell);
                                    } ?>>電話番号<sup>*</sup></p>
                            </th>
                            <td class="contact-body">
                                <input type="tel" name="tell" class="form-text" placeholder="例）011-596-0967" value="<?php echo $_SESSION['tell'] ?>" />
                                <?php if ($errmessageTell) {
                                    echo '<div class="err">';
                                    echo implode($errmessageTell);
                                    echo '</div>';
                                } ?>
                            </td>
                        </tr>

                        <tr>
                            <th class="contact-item contact-item_entry-msg contact-item_entry">
                                <p <?php echo $errmessageRedMotive; ?>>志望動機<sup>*</sup></p>
                            </th>
                            <td class="contact-body">
                                <textarea name="motive" class="form-textarea" placeholder="志望動機を記入してください" maxlength="1001"><?php echo $_SESSION['motive'] ?></textarea>
                                <?php
                                if ($errmessageMotive) {
                                    echo '<div class="err">';
                                    echo implode('<br>', $errmessageMotive);
                                    echo '</div>';
                                }
                                ?>
                            </td>
                        </tr>

                        <tr>
                            <th class="contact-item contact-item_entry-msg contact-item_entry">
                                <p <?php echo $errmessageRedPr; ?>>自己PR<sup>*</sup></p>
                            </th>
                            <td class="contact-body">
                                <textarea name="pr" class="form-textarea" placeholder="自己PRを記入してください" maxlength="1001"><?php echo $_SESSION['pr'] ?></textarea>
                                <?php
                                if ($errmessagePr) {
                                    echo '<div class="err">';
                                    echo implode('<br>', $errmessagePr);
                                    echo '</div>';
                                }
                                ?>
                            </td>
                        </tr>
                    </table>

                    <div class="form_privacy-text">
                        <p>個人情報の取扱いについて</p>
                    </div>
                    <div class="privacy_policy_text_area">
                        <p>1. 事業者の氏名又は名称<br>株式会社WINGROW</p>
                        <br>
                        <p>2. 個人情報保護管理者の氏名又は職名、所属及び連絡先<br>個人情報保護管理者<br>河原 綾香TEL: 011-596-0967</p>
                        <br>
                        <p>3. 個人情報の利用目的<br>当該フォームで取得した個人情報は、以下の目的で利用し、目的外の利用はいたしません。<br>・採用選考のため<br>・面談等の日程調整のご連絡のため<br>・適性検査実施のため<br>・ご応募に関するお問合せへの返答、事務連絡のため<br>・事務連絡のため</p>
                        <br>
                        <p>4. 個人情報の第三者への委託<br>当社が取得した個人情報の第三者への業務委託について当社は、当社が取得した個人情報の情報管理業務を第三者へ委託することはありません。</p>
                        <br>
                        <p>5. 個人情報の第三者への提供・共同利用<br>当社が取得した個人情報の第三者への提供・共同利用について当社は、次の場合を除いて、取得した個人情報を第三者に提供または共同利用することはありません。<br>・法令に基づき必要な場合<br>・人の生命、身体および財産等を保護するために緊急の必要性がある場合<br>・ご本人の同意がある場合</p>
                        <br>
                        <p>6. 個人情報保護のための安全管理<br>当社は、個人情報を保護するための規程類を定め、従業者全員に周知・徹底と啓発・教育を図るとともに、その遵守状況の監査を定期的に実施いたします。また、個人情報を保護するために必要な安全管理措置の維持・向上に努めてまいります。</p>
                        <br>
                        <p>7. 個人情報の開示等の手続<br>ご本人が、当社が保有するご自身の利用目的の通知、個人情報の開示、内容の訂正、追加又は削除、利用の停止、去及び第三者への提供の停止、第三者提供記録の開示）を求める場合は、以下の「個人情報お問い合わせ窓口」までご連絡ください。<br><br>株式会社WINGROW 個人情報お問合せ窓口<br>Email：privacy@wingrow.co.jp</p>
                        <br>
                        <p>8. 個人情報をご提供いただくことの任意性<br>ご本人が個人情報を与えることの任意性及び当該情報を与えなかった場合に本人に生じる結果個人情報のご提供に関しては、ご本人の任意となりますが、ご提供頂けない場合は、上記第3項の利用目的が達成できない場合があることをご了承いただくこととなります。</p>
                        <br>
                        <p>9. 当社Ｗｅｂサイトの運営について当社サイトでは、ご本人が当社Ｗｅｂサイトを再度訪問されたときなどに、より便利に閲覧して頂けるよう「クッキー（Cookie）」という技術を使用することがあります。これは、ご本人のコンピュータが当社Ｗｅｂサイトのどのページに訪れたかを記録しますが、ご本人が当社Ｗｅｂサイトにおいてご自身の個人情報を入力されない限り個人情報を特定、識別することはできません。クッキーの使用を希望されない場合は、ご本人のブラウザの設定を変更することにより、クッキーの使用を拒否することができます。その場合、一部または全部のサービスがご利用できなくなることがあります。</p>
                    </div>
                    <label class="checkbox_area">
                        <input type="checkbox" name="agree_privacy_policy" required>
                        <span>上記の個人情報の取扱いに関する事項に同意する</span>
                    </label>

                    <div class="button_area">
                        <input class="button" type="submit" name="confirm" value="確認する" />
                    </div>

                </div>
            </form>

        <?php } else if ($mode == 'confirm') { ?>
            <!-- 確認 -->
            <div class="contact_top">
                <div class="contact_text">
                    <p>CONFIRM</p>
                    <div class="contact_br"></div>
                    <!-- <p>入力情報に間違いが無いか確認をお願いします。</p> -->
                </div>
            </div>

            <!-- 確認 -->
            <form class="contact_form" action="./entry_contact.php" method="post">
                <div class="contact">

                    <table class="contact-table">



                        <tr>
                            <th class="contact-item">
                                <p>応募地域</p>
                            </th>
                            <td class="contact-body-box">
                                <div class="contact-body-text">
                                    <?php echo $_SESSION['region']; ?>
                                    <div>
                            </td>
                        </tr>

                        <!-- <tr>
                                        <th class="contact-item"><p>応募種別</p></th>
                                        <td class="contact-body-box">
                                            <div class="contact-body-text">
                                                <?php
                                                //  echo $_SESSION['type']; 
                                                ?>
                                            <div>
                                        </td>
                                    </tr> -->

                        <tr>
                            <th class="contact-item">
                                <p>応募職種</p>
                            </th>
                            <td class="contact-body-box">
                                <div class="contact-body-text">
                                    <?php echo $_SESSION['occupation']; ?>
                                    <div>
                            </td>
                        </tr>

                        <tr>
                            <th class="contact-item">
                                <p>お名前（漢字）</p>
                            </th>
                            <td class="contact-body-box">
                                <div class="contact-body-text">
                                    <?php echo $_SESSION['name']; ?>
                                    <div>
                            </td>
                        </tr>

                        <tr>
                            <th class="contact-item">
                                <p>お名前（カナ）</p>
                            </th>
                            <td class="contact-body-box">
                                <div class="contact-body-text">
                                    <?php echo $_SESSION['namekana']; ?>
                                    <div>
                            </td>
                        </tr>

                        <tr>
                            <th class="contact-item">
                                <p>性別</p>
                            </th>
                            <td class="contact-body-box">
                                <div class="contact-body-text">
                                    <?php echo $_SESSION['sex']; ?>
                                    <div>
                            </td>
                        </tr>

                        <tr>
                            <th class="contact-item">
                                <p>年齢</p>
                            </th>
                            <td class="contact-body-box">
                                <div class="contact-body-text">
                                    <?php echo $_SESSION['age']; ?>
                                    <div>
                            </td>
                        </tr>

                        <tr>
                            <th class="contact-item">
                                <p>メールアドレス</p>
                            </th>
                            <td class="contact-body-box">
                                <div class="contact-body-text">
                                    <?php echo $_SESSION['email']; ?>
                                    <div>
                            </td>
                        </tr>

                        <tr>
                            <th class="contact-item">
                                <p>電話番号</p>
                            </th>
                            <td class="contact-body-box">
                                <div class="contact-body-text">
                                    <?php echo $_SESSION['tell']; ?>
                                    <div>
                            </td>
                        </tr>


                        <tr>
                            <th class="contact-item">
                                <p>志望動機</p>
                            </th>
                            <td class="contact-body-box">
                                <div class="contact-body-text">
                                    <?php echo $_SESSION['motive']; ?>
                                    <div>
                            </td>
                        </tr>

                        <tr>
                            <th class="contact-item">
                                <p>自己PR</p>
                            </th>
                            <td class="contact-body-box">
                                <div class="contact-body-text">
                                    <?php echo $_SESSION['pr']; ?>
                                    <div>
                            </td>
                        </tr>

                    </table>

                    <div class="form_privacy-text_ev">
                        <p>個人情報保護方針</p>
                        <p>個人情報保護方針に同意する</p>

                    </div>


                    <div class="button_area_ev">
                        <input class="button_back" type="submit" name="back" value="情報変更" />
                        <input class="button_submit" type="submit" name="send" value="送信" />
                    </div>

                </div>
            </form>

        <?php } else { ?>
            <!-- 完了 -->
            <div class="contact_top">
                <div class="contact_text">
                    <p>COMPLETE</p>
                    <div class="contact_br"></div>
                    <p>ご応募ありがとうございます。</p>
                </div>
            </div>
        <?php } ?>

        <!-- B & C & R -->
        <div class="various">
            <div class="various_center">
                <a href="business.html" class="various_top">
                    <img src="imag/Rectangle20.jpg" alt="海外の街並み">
                    <div class="various_text">
                        <p>BUSINESS</p>
                        <!-- <p>テキストテキストテキストテキストテキス トテテキストテキストテキストテ テキストテキストテキストテキストテキ ストテテキストテキストテキストテ テキストテキストテキストテキストテキ ストテテキストテキストテキストテ</p> -->
                    </div>
                </a>
                <div class="various_under">
                    <a href="first_contact.php" class="various_right">
                        <img src="imag/Rectangle28.jpg" alt="海外の新聞">
                        <div class="various_text various_text_right">
                            <p>CONTACT</p>
                            <!-- <p>テキストテキスト</p> -->
                        </div>
                    </a>
                    <a href="recurite.html" class="various_left">
                        <img src="imag/recruit-bus.jpg" alt="海外のバス">
                        <div class="various_text  various_text_left">
                            <p>RECRUIT</p>
                            <!-- <p>テキストテキストテキストテキスト</p> -->
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- フッター -->
        <div class="foot_nav">
            <div class="foot_nav-flex">
                <div class="foot_logo">
                    <a href="index.html"><img src="imag/WIBGROW-logo.png" alt="wingrowロゴ"></a>
                </div>
                <!-- <div class="foot_navs">
                <a href="company.html"><p>COMPANY</p></a>
                <a href="business.html"><p>BUSINESS</p></a>
                <a href="recurite.html"><p>RECRUIT</p></a>
                <a href="first_contact.php"><p>CONTACT</p></a>
                </div> -->
            </div>


            <div class="foot_contents">

                <div class="foot_address">
                    <p>Main office</p>
                    <p>Fu-jya-susapporo Bld.10F,
                        Kita2-jonishi,<br>
                        Sapporo Shi Chuo Ku, <br class="pc_br">
                        Hokkaido, 060-0002, Japan<br>
                        TEL：011-596-0967
                        / FAX:011-206-0129</p>
                </div>

                <div class="foot_address">
                    <p>Osaka office</p>
                    <p>10F, Ruo-go333,<br class="pc_br">
                        Minamisemba,<br class="sp_br"> Osaka Shi <br class="pc_br">
                        Chuo Ku, Osaka Fu, <br>
                        542-0081, Japan</p>
                </div>

                <div class="foot_address">
                    <p>Tokyo office</p>
                    <p>Toko Bld.9F, <br class="pc_br">
                        5-15-7 Shinjuku,<br>
                        Shinjuku ku, Tokyo To<br class="pc_br">
                        160-0022, Japan</p>
                </div>

                <div class="foot_address">
                    <p>Fukuoka office</p>
                    <p>Tenzinsan Bld.3F,<br class="pc_br">
                        Tenjin, Fukuoka Shi Chuo Ku,<br>
                        Fukuoka Ken, 810-0001, Japan</p>
                </div>

            </div>

        </div>




    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.5/ScrollTrigger.min.js"></script>
    <script src="js/script.js" defer></script>
    <script type="text/javascript" src="js/luxy.min.js" charset="utf-8"></script>
</body>

</html>
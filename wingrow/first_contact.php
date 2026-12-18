<?php
session_start();
require_once __DIR__ . '/turnstile.php';
$mode = 'input';
$errmessageTurnstile = '';
// $errmessageKinds = array();
$errmessageName = array();
$errmessageEmail = array();
$errmessageMessage = array();
$errmessageRedKinds = array();
$errmessageRedName = array();
$errmessageRedEmail = array();
$errmessageRedMessage = array();

if (isset($_POST['back']) && $_POST['back']) {
    unset($_SESSION['turnstile_ok']);
} else if (isset($_POST['confirm']) && $_POST['confirm']) {

    // if( !$_POST['kinds']){
    //     $errmessageKinds[] = "入力必須項目です";
    //     $errmessageRedKinds[] = ' style="color: red;" ';
    // }
    // $_SESSION['kinds'] = htmlspecialchars($_POST['kinds'], ENT_QUOTES);

    if (!isset($_POST['name']) || $_POST['name'] === '') {
        $errmessageName[] = '入力必須項目です';
        $errmessageRedName = 'style="color: red;"';
    } else if (mb_strlen($_POST['name']) > 50) {
        $errmessageName[] = '50文字以内にしてください';
        $errmessageRedName = 'style="color: red;"';
    }
    $_SESSION['name'] = isset($_POST['name']) ? htmlspecialchars($_POST['name'], ENT_QUOTES) : '';

    if (!isset($_POST['email']) || $_POST['email'] === '') {
        $errmessageEmail[] = '入力必須項目です';
        $errmessageRedEmail = 'style="color: red;"';
    } else if (mb_strlen($_POST['email']) > 200) {
        $errmessageEmail[] = '200文字以内にしてください';
        $errmessageRedEmail = 'style="color: red;"';
    } else if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errmessageEmail[] = 'E-MAILが不正です';
        $errmessageRedEmail[] = ' style="color: red;" ';
    }
    $_SESSION['email'] = isset($_POST['email']) ? htmlspecialchars($_POST['email'], ENT_QUOTES) : '';

    $_SESSION['tel'] = htmlspecialchars($_POST['tel'], ENT_QUOTES);

    if (!isset($_POST['message']) || $_POST['message'] === '') {
        $errmessageMessage[] = '入力必須項目です';
        $errmessageRedMessage = 'style="color: red;"';
    } else if (mb_strlen($_POST['message']) > 1000) {
        $errmessageMessage[] = '1000文字以内にしてください';
        $errmessageRedMessage = 'style="color: red;"';
    }
    $_SESSION['message'] = isset($_POST['message']) ? htmlspecialchars($_POST['message'], ENT_QUOTES) : '';

    if ($errmessageName || $errmessageEmail || $errmessageMessage || $errmessageRedKinds || $errmessageRedName || $errmessageRedEmail || $errmessageRedMessage) {
        $mode = 'input';
    } else if (!turnstile_verify(isset($_POST['cf-turnstile-response']) ? $_POST['cf-turnstile-response'] : '')) {
        $errmessageTurnstile = '確認に失敗しました。もう一度お試しください。';
        $mode = 'input';
    } else {
        $_SESSION['turnstile_ok'] = true;
        $mode = 'confirm';
    }
} else if (isset($_POST['send']) && $_POST['send']) {
    if (empty($_SESSION['turnstile_ok'])) {
        $errmessageTurnstile = '確認に失敗しました。もう一度お試しください。';
        $mode = 'input';
    } else {
    $gomessage = "お問い合わせを受け付けました。\r\n"
        // ."お問い合わせ種別：" . $_SESSION['kinds'] . "\r\n"
        . "NAME：" . $_SESSION['name'] . "\r\n"
        . "E-MAIL：" . $_SESSION['email'] . "\r\n"
        . "PHONE NUMBER：" . $_SESSION['tel'] . "\r\n"
        . "CONTENT：\r\n"
        . preg_replace("/\r\n|\r|\n/", "\r\n", $_SESSION['message']) . "\r\n"
        . "※このメールは自動返信です。担当者からのメールをお待ちください。";

    $message = "お問い合わせを受け付けました。\r\n"
        // ."お問い合わせ種別：" . $_SESSION['kinds'] . "\r\n"
        . "NAME：" . $_SESSION['name'] . "\r\n"
        . "E-MAIL：" . $_SESSION['email'] . "\r\n"
        . "PHONE NUMBER：" . $_SESSION['tel'] . "\r\n"
        . "CONTENT：\r\n"
        . preg_replace("/\r\n|\r|\n/", "\r\n", $_SESSION['message']);

    mb_language("ja");
    mb_internal_encoding("UTF-8");
    mb_send_mail($_SESSION['email'], 'お問い合わせありがとうございます', $gomessage);
    // メールアドレスを変更する場合はここを変更する
    mb_send_mail('info@wingrow.co.jp', 'ホームページからお問い合わせがありました。', $message);
    $_SESSION = array();
    $mode = 'send';
    }
} else {
    // $_SESSION['kinds'] = "";
    $_SESSION['name'] = "";
    $_SESSION['email'] = "";
    $_SESSION['tel'] = "";
    $_SESSION['message'] = "";
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no">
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
</head>

<body class="close">
    <!-- トップナビ -->
    <script src="js/top-nav.js"></script>

    <!-- ぬるぬる -->
    <div id="luxy">

        <?php if ($mode == 'input') { ?>
            <!-- 入力 -->
            <div class="contact_top">
                <div class="contact_text">
                    <p>CONTACT</p>
                    <div class="contact_br"></div>
                    <!-- <p>株式会社WinGrowへのお問い合わせ・ご質問などは、下記のフォームをご利用下さい。<br>
                            弊社担当者よりご連絡差し上げます。<br>
                            お問い合わせの際は、必ず個人情報の利用に関する同意書をご確認いただき、<br class="pc_br">
                            同意のうえ送信いただきますようお願いいたします。</p>
                            <p>TEL：011-596-0967</p> -->
                </div>
            </div>
            <form class="contact_form" action="./first_contact.php" method="post">
                <div class="contact">
                    <table class="contact-table">

                        <tr>

                            <th class="contact-item">
                                <p <?php echo $errmessageRedName; ?>>NAME<sup>*</sup></p>
                            </th>
                            <td class="contact-body contact-body2 contact-body_kinds-sp">
                                <input type="text" name="name" class="form-text" placeholder="例）山田　太郎" value="<?php echo $_SESSION['name']; ?>" />
                                <?php if ($errmessageName) {
                                    echo '<div class="err">';
                                    echo implode($errmessageName);
                                    echo '</div>';
                                } ?>
                            </td>
                        </tr>

                        <tr>
                            <th class="contact-item">
                                <p <?php echo $errmessageRedEmail; ?>>E-MAIL<sup>*</sup></p>
                            </th>
                            <td class="contact-body contact-body2 contact-body_kinds-sp">
                                <input type="email" name="email" class="form-text" placeholder="例）info@aaaaaaa.co.jp" value="<?php echo $_SESSION['email'] ?>" />
                                <?php if ($errmessageEmail) {
                                    echo '<div class="err">';
                                    echo implode($errmessageEmail);
                                    echo '</div>';
                                } ?>
                            </td>
                        </tr>
                        <tr>
                            <th class="contact-item">
                                <p>PHONE NUMBER</p>
                            </th>
                            <td class="contact-body contact-body2 contact-body_kinds-sp">
                                <input type="tel" name="tel" class="form-text" placeholder="例）011-596-0967" value="<?php echo $_SESSION['tel'] ?>" />
                            </td>
                        </tr>
                        <tr>
                            <th class="contact-item">
                                <p <?php echo $errmessageRedMessage; ?>>CONTENT<sup>*</sup></p>
                            </th>
                            <td class="contact-body contact-body2 contact-body_kinds-sp">
                                <textarea name="message" class="form-textarea" placeholder="お問い合わせ内容を記入してください" maxlength="1001"><?php echo $_SESSION['message'] ?></textarea>
                                <?php
                                if ($errmessageMessage) {
                                    echo '<div class="err">';
                                    echo implode('<br>', $errmessageMessage);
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
                        <p>3. 個人情報の利用目的<br>当社が「CONTACT」（お問い合わせ）フォームで取得・保有する個人情報の利用目的当社が「CONTACT」フォームで取得した個人情報は、厳重なる管理の上、以下の利用目的の範囲内で利用し、目的外の利用はいたしません。</p>
                        <br>
                        <p>4. 個人情報の委託<br>当社が取得した個人情報の第三者への業務委託について当社は、当社が取得した個人情報の情報管理業務を第三者へ委託することはありません。</p>
                        <br>
                        <p>5. 個人情報の提供・共同利用<br>当社が取得した個人情報の第三者への提供・共同利用について当社は、次の場合を除いて、取得した個人情報を第三者に提供または共同利用することはありません。<br>・法令に基づき必要な場合<br>・人の生命、身体および財産等を保護するために緊急の必要性がある場合<br>・ご本人の同意がある場合</p>
                        <br>
                        <p>6. 個人情報保護のための安全管理<br>当社は、個人情報を保護するための規程類を定め、従業者全員に周知・徹底と啓発・教育を図るとともに、その遵守状況の監査を定期的に実施いたします。また、個人情報を保護するために必要な安全管理措置の維持・向上に努めてまいります。</p>
                        <br>
                        <p>7. 個人情報の開示等の手続<br>ご本人が、当社が保有するご自身の個人情報の開示等（利用目的の通知、個人情報の開示、内容の訂正、追加又は削除、利用の停止、消去及び第三者への提供の停止、第三者提供記録の開示）を求める場合は、以下の「個人情報お問い合わせ窓口」までご連絡ください。<br><br>株式会社WINGROW 個人情報お問合せ窓口<br>Email：privacy@wingrow.co.jp</p>
                        <br>
                        <p>8. 個人情報をご提供いただくことの任意性<br>ご本人が個人情報を与えることの任意性及び当該情報を与えなかった場合に本人に生じる結果個人情報のご提供に関しては、ご本人の任意となりますが、ご提供頂けない場合は、上記第3項の利用目的が達成できない場合があることをご了承いただくこととなります。</p>
                        <br>
                        <p>9. 当社Ｗｅｂサイトの運営<br>当社Ｗｅｂサイトの運営について当社サイトでは、ご本人が当社Ｗｅｂサイトを再度訪問されたときなどに、より便利に閲覧して頂けるよう「クッキー（Cookie）」という技術を使用することがあります。</p>
                        <br>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;これは、ご本人のコンピュータが当社Ｗｅｂサイトのどのページに訪れたかを記録しますが、ご本人が当社Ｗｅｂサイトにおいてご自身の個人情報を入力されない限り個人情報を特定、識別することはできません。クッキーの使用を希望されない場合は、ご本人のブラウザの設定を変更することにより、クッキーの使用を拒否することができます。その場合、一部または全部のサービスがご利用できなくなることがあります。</p>

                    </div>
                    <label class="checkbox_area">
                        <input type="checkbox" name="agree_privacy_policy" required>
                        <span>上記の個人情報の取扱いに関する事項に同意する</span>
                    </label>

                    <?php if ($errmessageTurnstile !== '') { ?>
                        <p style="color: red; text-align: center;"><?php echo htmlspecialchars($errmessageTurnstile, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php } ?>
                    <div class="cf-turnstile" data-sitekey="<?php echo htmlspecialchars(TURNSTILE_SITEKEY, ENT_QUOTES, 'UTF-8'); ?>" data-theme="dark"></div>
                    <div class="button_area">
                        <input class="button" type="submit" name="confirm" value="CONFIRM" />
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

            <form class="contact_form" action="./first_contact.php" method="post">
                <div class="contact">

                    <table class="contact-table">




                        <tr>
                            <th class="contact-item">
                                <p>NAME</p>
                            </th>
                            <td class="contact-body contact-body2-box">
                                <div class="contact-body-text">
                                    <?php echo $_SESSION['name']; ?>
                                    <div>
                            </td>
                        </tr>

                        <tr>
                            <th class="contact-item">
                                <p>E-MAIL</p>
                            </th>
                            <td class="contact-body contact-body2-box">
                                <div class="contact-body-text">
                                    <?php echo $_SESSION['email']; ?>
                                    <div>
                            </td>
                        </tr>

                        <tr>
                            <th class="contact-item">
                                <p>PHONE NUMBER</p>
                            </th>
                            <td class="contact-body contact-body2-box">
                                <div class="contact-body-text">
                                    <?php echo $_SESSION['tel']; ?>
                                    <div>
                            </td>
                        </tr>


                        <tr>
                            <th class="contact-item">
                                <p>CONTENT</p>
                            </th>
                            <td class="contact-body contact-body2-box">
                                <div class="contact-body-text">
                                    <?php echo $_SESSION['message']; ?>
                                    <div>
                            </td>
                        </tr>
                    </table>

                    <div class="form_privacy-text_ev">
                        <p>個人情報の取扱いについて</p>
                        <p>同意する</p>

                    </div>


                    <div class="button_area_ev">
                        <input class="button_back" type="submit" name="back" value="BACK" />
                        <input class="button_submit" type="submit" name="send" value="SEND" />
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
        <script src="js/bcr.js"></script>

        <!-- フッター -->
        <script src="js/footer.js"></script>


    </div>




    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.5/ScrollTrigger.min.js"></script>
    <script src="js/script.js" defer></script>
    <script type="text/javascript" src="js/luxy.min.js" charset="utf-8"></script>
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
</body>

</html>
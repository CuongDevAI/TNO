<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/phpmailer/phpmailer/src/Exception.php';
require 'vendor/phpmailer/phpmailer/src/PHPMailer.php';
require 'vendor/phpmailer/phpmailer/src/SMTP.php';
require 'vendor/phpmailer/phpmailer/src/OAuth.php';
require 'vendor/phpmailer/phpmailer/src/POP3.php';

class MailAuthModel extends DbCore
{
    protected $mail;

    public function __construct()
    {
        parent::__construct();
        $this->mail = new PHPMailer(true);
        $this->mail->SMTPDebug = SMTP::DEBUG_SERVER;
        $this->mail->isSMTP();
        $this->mail->Host = 'smtp.gmail.com';
        $this->mail->SMTPAuth = true;
        $this->mail->Username = 'ativeforwork@gmail.com';
        $this->mail->Password = 'lbmt vfcv opav ztwx';
        $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $this->mail->Port = 587;

        // Sửa thành cùng địa chỉ với tài khoản xác thực
        $this->mail->setFrom('ativeforwork@gmail.com', 'TN Online');

        // Thêm cấu hình SSL
        $this->mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ]
        ];
    }

    public function sendOpt($email, $opt)
    {
        try {
            $this->mail->addAddress($email); // Thêm địa chỉ nhận
            $this->mail->isHTML(true);   // Set email format HTML
            $this->mail->Subject = 'OPT';
            $this->mail->Body = '<div style="font-family: Helvetica,Arial,sans-serif;min-width:1000px;overflow:auto;line-height:2">
                <div style="margin:50px auto;width:70%;padding:20px 0">
                <div style="border-bottom:1px solid #eee">
                    <a href="#" style="font-size:1.4em;color: #00466a;text-decoration:none;font-weight:600">TN Online</a>
                </div>
                <p style="font-size:1.1em">Hi,</p>
                <p>Cảm ơn bạn đã tin tưởng đồng hành cùng TN Online. Đây là mã OTP của bạn, OTP sẽ hết hiệu lực trong vòng 5 phút. OTP: </p>
                <h2 style="background: #00466a;margin: 0 auto;width: max-content;padding: 0 10px;color: #fff;border-radius: 4px;">' . $opt . '</h2>
                <p style="font-size:0.9em;">Xin trân trọng cảm ơn,<br />TN Online</p>
                <hr style="border:none;border-top:1px solid #eee" />
                <div style="float:right;padding:8px 0;color:#aaa;font-size:0.8em;line-height:1;font-weight:300">
                    <p>HUMG</p>
                    <p>18 P. Viên, Đông Ngạc, Bắc Từ Liêm, Hà Nội 100000</p>
                    <p>Việt Nam</p>
                </div>
                </div>
                </div>';
            //AltBody: Đây là thuộc tính được sử dụng để chỉ định nội dung thay thế cho email khi nó được gửi dưới định dạng văn bản thuần túy (plain text).
            // Nếu người nhận sử dụng một ứng dụng email không hỗ trợ định dạng HTML, họ sẽ thấy nội dung được chỉ định trong AltBody.
            $this->mail->AltBody = 'Đây là email OPT nhưng ứng dụng email của bạn không hỗ trợ định dạng HTML hãy liên hệ với chúng tôi để được hỗ trợ, xin cảm ơn.';
            $this->mail->send();
            echo "Success send";
        } catch (Exception $e) {
            echo "Email không được gửi đi. Mailer Error: {$this->mail->ErrorInfo}";
        }
    }
}

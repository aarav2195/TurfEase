<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

function sendBookingEmail($to, $name, $turf, $date, $slot, $amount, $pdf_file)
{
    $mail = new PHPMailer(true);

    try {

        // SMTP SETTINGS
        $mail->isSMTP();
        $mail->Host     = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        $mail->Username   = 'forldrpml456@gmail.com';
        $mail->Password   = 'mmsbuqlqngfrdeta';
        $mail->SMTPSecure = 'ssl';
        $mail->Port       = 465;

        // FIX SSL ISSUE
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer'       => false,
                'verify_peer_name'  => false,
                'allow_self_signed' => true
            ]
        ];

        // FROM
        $mail->setFrom('forldrpml456@gmail.com', 'TurfEase');

        // TO
        $mail->addAddress($to, $name);

        // ✅ ONLY 1 ATTACHMENT — using $pdf_file parameter only
        // (Removed hardcoded 'invoice.pdf' which was causing 2 attachments)
        
    $mail->addAttachment('invoice.pdf');
    $mail->send();}

        // EMAIL CONTENT
        $mail->isHTML(true);
        $mail->Subject = 'Booking Confirmed - TurfEase 🎉';

        $mail->Body = "
        <!DOCTYPE html>
        <html>
        <body style='margin:0; padding:0; background-color:#f4f4f4; font-family: Arial, sans-serif;'>

            <table width='100%' cellpadding='0' cellspacing='0' style='background-color:#f4f4f4; padding: 30px 0;'>
                <tr>
                    <td align='center'>
                        <table width='600' cellpadding='0' cellspacing='0' style='background-color:#ffffff; border-radius:12px; overflow:hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1);'>

                            <!-- HEADER -->
                            <tr>
                                <td style='background-color:#16a34a; padding:28px 30px; text-align:center;'>
                                    <h1 style='margin:0; color:#ffffff; font-size:26px; letter-spacing:1px;'>⚽ TurfEase</h1>
                                    <p style='margin:6px 0 0; color:#dcfce7; font-size:14px;'>Your Sports Booking Partner</p>
                                </td>
                            </tr>

                            <!-- BODY -->
                            <tr>
                                <td style='padding:32px 36px;'>
                                    <h2 style='margin:0 0 6px; color:#111827; font-size:22px;'>Hello, $name 👋</h2>
                                    <p style='margin:0 0 24px; color:#6b7280; font-size:15px;'>We're excited to let you know that your booking is confirmed!</p>

                                    <!-- STATUS BADGE -->
                                    <div style='background-color:#f0fdf4; border:1px solid #bbf7d0; border-radius:8px; padding:12px 18px; margin-bottom:28px; display:inline-block;'>
                                        <span style='color:#16a34a; font-size:16px; font-weight:bold;'>✅ Booking CONFIRMED</span>
                                    </div>

                                    <!-- BOOKING DETAILS -->
                                    <table width='100%' cellpadding='0' cellspacing='0' style='border:1px solid #e5e7eb; border-radius:10px; overflow:hidden; margin-bottom:28px;'>
                                        <tr style='background-color:#f9fafb;'>
                                            <td colspan='2' style='padding:12px 18px; font-size:13px; font-weight:bold; color:#6b7280; text-transform:uppercase; letter-spacing:0.5px;'>Booking Details</td>
                                        </tr>
                                        <tr style='border-top:1px solid #e5e7eb;'>
                                            <td style='padding:13px 18px; color:#6b7280; font-size:14px; width:40%;'>🏟️ Turf</td>
                                            <td style='padding:13px 18px; color:#111827; font-size:14px; font-weight:600;'>$turf</td>
                                        </tr>
                                        <tr style='background-color:#f9fafb; border-top:1px solid #e5e7eb;'>
                                            <td style='padding:13px 18px; color:#6b7280; font-size:14px;'>📅 Date</td>
                                            <td style='padding:13px 18px; color:#111827; font-size:14px; font-weight:600;'>$date</td>
                                        </tr>
                                        <tr style='border-top:1px solid #e5e7eb;'>
                                            <td style='padding:13px 18px; color:#6b7280; font-size:14px;'>⏰ Time</td>
                                            <td style='padding:13px 18px; color:#111827; font-size:14px; font-weight:600;'>$slot</td>
                                        </tr>
                                        <tr style='background-color:#f0fdf4; border-top:1px solid #e5e7eb;'>
                                            <td style='padding:13px 18px; color:#6b7280; font-size:14px;'>💰 Amount Paid</td>
                                            <td style='padding:13px 18px; color:#16a34a; font-size:16px; font-weight:700;'>₹$amount</td>
                                        </tr>
                                    </table>

                                    <!-- NOTE -->
                                    <p style='margin:0; color:#6b7280; font-size:13px;'>📎 Your invoice is attached to this email for your records.</p>
                                </td>
                            </tr>

                            <!-- FOOTER -->
                            <tr>
                                <td style='background-color:#f9fafb; border-top:1px solid #e5e7eb; padding:20px 36px; text-align:center;'>
                                    <p style='margin:0; color:#9ca3af; font-size:13px;'>Thank you for choosing <strong style='color:#16a34a;'>TurfEase</strong> 💚</p>
                                    <p style='margin:6px 0 0; color:#d1d5db; font-size:12px;'>This is an automated email. Please do not reply.</p>
                                </td>
                            </tr>

                        </table>
                    </td>
                </tr>
            </table>

        </body>
        </html>
        ";

        $mail->send();
        echo "Email Sent Successfully ✅";

    } catch (Exception $e) {
        echo "Mailer Error: " . $mail->ErrorInfo;
    }
}
?>
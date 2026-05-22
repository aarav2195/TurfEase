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

        // YOUR EMAIL
        $mail->Username = 'forldrpml456@gmail.com';

        // YOUR APP PASSWORD (NO SPACES)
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

        // EMAIL CONTENT
        $mail->isHTML(true);
        $mail->Subject = '🎉 Booking Confirmed — TurfEase';

        $mail->Body = "
<!DOCTYPE html>
<html lang='en'>
<head>
  <meta charset='UTF-8'>
  <meta name='viewport' content='width=device-width, initial-scale=1.0'>
  <title>Booking Confirmed</title>
</head>
<body style='margin:0;padding:0;background-color:#0b0f0e;font-family:Arial,Helvetica,sans-serif;'>

  <!-- OUTER WRAPPER -->
  <table width='100%' cellpadding='0' cellspacing='0' border='0' style='background-color:#0b0f0e;padding:32px 16px;'>
    <tr>
      <td align='center'>

        <!-- EMAIL CARD -->
        <table width='520' cellpadding='0' cellspacing='0' border='0'
               style='max-width:520px;width:100%;background-color:#131a18;border-radius:16px;
                      border:1px solid #1e2d29;overflow:hidden;'>

          <!-- ===== HEADER BANNER ===== -->
          <tr>
            <td style='background:linear-gradient(135deg,#0d211b 0%,#0f2a20 100%);
                        padding:28px 32px 24px;border-bottom:1px solid #1e2d29;'>
              <table width='100%' cellpadding='0' cellspacing='0' border='0'>
                <tr>
                  <td>
                    <!-- Brand -->
                    <table cellpadding='0' cellspacing='0' border='0'>
                      <tr>
                        <td style='width:18px;height:3px;background-color:#00e87a;
                                    border-radius:2px;vertical-align:middle;'></td>
                        <td style='padding-left:8px;font-family:Arial,sans-serif;
                                    font-size:11px;font-weight:700;letter-spacing:3px;
                                    text-transform:uppercase;color:#00e87a;vertical-align:middle;'>
                          TurfEase
                        </td>
                      </tr>
                    </table>
                    <!-- Heading -->
                    <p style='margin:14px 0 0;font-size:22px;font-weight:800;color:#e4ede9;
                               line-height:1.25;'>
                      Booking <span style='color:#00e87a;'>Confirmed!</span>
                    </p>
                    <p style='margin:6px 0 0;font-size:13px;color:#5a7a70;'>
                      Your slot is locked in. See you on the turf! ⚽
                    </p>
                  </td>
                  <!-- Checkmark badge -->
                  <td align='right' valign='top'>
                    <div style='width:48px;height:48px;background-color:rgba(0,232,122,0.12);
                                border-radius:50%;border:2px solid rgba(0,232,122,0.35);
                                text-align:center;line-height:48px;font-size:22px;
                                display:inline-block;'>✅</div>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- ===== GREETING ===== -->
          <tr>
            <td style='padding:24px 32px 0;'>
              <p style='margin:0;font-size:15px;color:#e4ede9;'>
                Hello <strong style='color:#00e87a;'>$name</strong> 👋
              </p>
              <p style='margin:8px 0 0;font-size:13px;color:#5a7a70;line-height:1.6;'>
                Great news! Your turf booking has been confirmed. 
                Here's a summary of your reservation:
              </p>
            </td>
          </tr>

          <!-- ===== BOOKING DETAILS CARD ===== -->
          <tr>
            <td style='padding:20px 32px;'>
              <table width='100%' cellpadding='0' cellspacing='0' border='0'
                     style='background-color:#192320;border-radius:12px;
                            border:1px solid #1e2d29;overflow:hidden;'>

                <!-- Card Header -->
                <tr>
                  <td colspan='2'
                      style='background-color:#0f2019;padding:12px 16px;
                             border-bottom:1px solid #1e2d29;'>
                    <table cellpadding='0' cellspacing='0' border='0'>
                      <tr>
                        <td style='width:32px;height:32px;background-color:rgba(0,232,122,0.1);
                                    border-radius:8px;text-align:center;line-height:32px;
                                    font-size:15px;'>🏟</td>
                        <td style='padding-left:10px;'>
                          <p style='margin:0;font-size:13px;font-weight:700;color:#e4ede9;'>$turf</p>
                          <p style='margin:2px 0 0;font-size:11px;color:#5a7a70;'>Sports Turf Booking</p>
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>

                <!-- Row: Date -->
                <tr>
                  <td style='padding:11px 16px;border-bottom:1px solid rgba(255,255,255,0.03);'>
                    <table cellpadding='0' cellspacing='0' border='0'>
                      <tr>
                        <td style='width:24px;height:24px;background-color:rgba(255,255,255,0.04);
                                    border-radius:5px;text-align:center;line-height:24px;font-size:11px;'>📅</td>
                        <td style='padding-left:8px;font-size:12px;color:#5a7a70;'>Date</td>
                      </tr>
                    </table>
                  </td>
                  <td align='right'
                      style='padding:11px 16px;border-bottom:1px solid rgba(255,255,255,0.03);
                             font-size:12px;font-weight:600;color:#e4ede9;'>$date</td>
                </tr>

                <!-- Row: Time Slot -->
                <tr>
                  <td style='padding:11px 16px;border-bottom:1px solid rgba(255,255,255,0.03);'>
                    <table cellpadding='0' cellspacing='0' border='0'>
                      <tr>
                        <td style='width:24px;height:24px;background-color:rgba(255,255,255,0.04);
                                    border-radius:5px;text-align:center;line-height:24px;font-size:11px;'>⏰</td>
                        <td style='padding-left:8px;font-size:12px;color:#5a7a70;'>Time Slot</td>
                      </tr>
                    </table>
                  </td>
                  <td align='right'
                      style='padding:11px 16px;border-bottom:1px solid rgba(255,255,255,0.03);
                             font-size:12px;font-weight:600;color:#e4ede9;'>$slot</td>
                </tr>

                <!-- Row: Player -->
                <tr>
                  <td style='padding:11px 16px;'>
                    <table cellpadding='0' cellspacing='0' border='0'>
                      <tr>
                        <td style='width:24px;height:24px;background-color:rgba(255,255,255,0.04);
                                    border-radius:5px;text-align:center;line-height:24px;font-size:11px;'>👤</td>
                        <td style='padding-left:8px;font-size:12px;color:#5a7a70;'>Player</td>
                      </tr>
                    </table>
                  </td>
                  <td align='right'
                      style='padding:11px 16px;font-size:12px;font-weight:600;color:#e4ede9;'>$name</td>
                </tr>

              </table>
            </td>
          </tr>

          <!-- ===== AMOUNT STRIP ===== -->
          <tr>
            <td style='padding:0 32px 24px;'>
              <table width='100%' cellpadding='0' cellspacing='0' border='0'
                     style='background:linear-gradient(120deg,rgba(0,232,122,0.09),rgba(0,184,95,0.05));
                            border:1px solid rgba(0,232,122,0.2);border-radius:12px;'>
                <tr>
                  <td style='padding:14px 18px;'>
                    <p style='margin:0;font-size:10px;text-transform:uppercase;letter-spacing:2px;color:#5a7a70;'>
                      Total Amount Paid
                    </p>
                    <p style='margin:4px 0 0;font-size:28px;font-weight:800;color:#00e87a;line-height:1;'>
                      <sup style='font-size:14px;vertical-align:top;margin-top:6px;display:inline-block;'>₹</sup>$amount
                    </p>
                  </td>
                  <td align='right' style='padding:14px 18px;'>
                    <div style='width:40px;height:40px;background-color:rgba(0,232,122,0.1);
                                border-radius:10px;text-align:center;line-height:40px;
                                font-size:18px;display:inline-block;'>💰</div>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- ===== INVOICE NOTE ===== -->
          <tr>
            <td style='padding:0 32px 24px;'>
              <table width='100%' cellpadding='0' cellspacing='0' border='0'
                     style='background-color:rgba(0,232,122,0.05);border-radius:10px;
                            border:1px solid rgba(0,232,122,0.12);'>
                <tr>
                  <td style='padding:12px 16px;'>
                    <p style='margin:0;font-size:12px;color:#5a7a70;line-height:1.6;'>
                      📎 &nbsp;Your <strong style='color:#00e87a;'>booking invoice</strong> is attached to this email as a PDF. 
                      Please keep it for your records.
                    </p>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- ===== DIVIDER ===== -->
          <tr>
            <td style='padding:0 32px;'>
              <div style='height:1px;background-color:#1e2d29;'></div>
            </td>
          </tr>

          <!-- ===== FOOTER ===== -->
          <tr>
            <td style='padding:20px 32px 28px;text-align:center;'>
              <p style='margin:0 0 6px;font-size:13px;color:#e4ede9;'>
                Thank you for choosing <strong style='color:#00e87a;'>TurfEase</strong> 💚
              </p>
              <p style='margin:0;font-size:11px;color:#2e4840;'>
                🔒 This is an automated confirmation. Please do not reply to this email.
              </p>
            </td>
          </tr>

        </table>
        <!-- END EMAIL CARD -->

        <!-- OUTER FOOTER NOTE -->
        <p style='margin:16px 0 0;font-size:10px;color:#2e4840;text-align:center;'>
          © 2026 TurfEase. All rights reserved.
        </p>

      </td>
    </tr>
  </table>

</body>
</html>
        ";

        
        $mail->addAttachment($pdf_file);
        $mail->send();

        echo "Email Sent Successfully ✅";

    } catch (Exception $e) {
        echo "Mailer Error: " . $mail->ErrorInfo;
    }
}
?>
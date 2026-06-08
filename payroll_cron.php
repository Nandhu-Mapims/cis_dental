<?PHP 
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include("config.php");
include("widget.php");
//include("../public_html/cis/config.php");
date_default_timezone_set(ADMIN_TIME_ZONE);
$a_user_dt=date("Y-m-d H:i:s");
$a_user_dt="2017-05-01 02:03:04";
$a_user_ip=$_SERVER['REMOTE_ADDR'];
$sql_c_academic='SELECT * FROM basic_cron_tb WHERE id=1 AND c_status=1 ';
$result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
if(mysqli_num_rows($result_c_academic)>0)
{
    $row_c_academic=mysqli_fetch_array($result_c_academic);
    $id=$row_c_academic['id'];
    $c_title=$row_c_academic['c_title'];
    $c_cron_day=$row_c_academic['cron_day'];
    if($c_cron_day==date('d',strtotime($a_user_dt)))
    {
      $sql_section="SELECT * FROM  basic_cron_email WHERE  del=1 AND cron_id='$id' ORDER BY id ASC";
      $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
      $final_cron_email=array();
      while(($row_section=mysqli_fetch_array($result_section))!=false)
      {

        $r_email_name=$row_section['email_name'];
        $r_email_id=$row_section['email_id'];
        $r_id=$row_section['id'];
        $r_email_name=stripslashes($r_email_name);
        $r_email_id=stripslashes($r_email_id);
        if(trim($r_email_id))
        {
        $final_cron_email[$r_id]['name']=$r_email_name;
        $final_cron_email[$r_id]['email']=trim($r_email_id);
        }
      }

      $payroll_month_ref=date('Y-m',strtotime($a_user_dt." -1 month")).'-01';
      $payroll_month_ref=date('Y-m-d',strtotime($payroll_month_ref));
      if(sizeof($final_cron_email)>0)
      {
        $ref_copy_type='Original Copy';
        include("payroll_pdf_widget.php");
        $final_file_name=generatePayroll($payroll_month_ref, $ref_copy_type, 'email', $final_cron_email);

        if($final_file_name)
        {
        $from_name="APDCH";
        $from_mail="info@apdch.edu.in";
        $subject_name="APDCH: Payroll Report ".date("F Y",strtotime($payroll_month_ref));
        require 'assets/email/PHPMailerAutoload.php';
        foreach($final_cron_email as $eid => $edetails)
        {
          print_R($edetails);
        $message="Dear ".$edetails['name'].",<br>
        <p>Thank you for choosing to receive e-statements<br>
        Please find attached the e-statement for APDCH Payroll Report from ".date("d/m/Y",strtotime($payroll_month_ref))." to ".date("t/m/Y",strtotime($payroll_month_ref)).".<br>
        The attached statement is password protected and can be viewed by entering a 7-digit password.
        Your password is a combination of the first 3 letters of month name,
        in lower case and the 4 digits of Year (Numeric).</p><br><p>
        You will need Adobe Reader ver. 6.0 or above to open your statement.
        Incase you are not able to print from your current version of Adobe Reader,
        Please download the latest version from www.adobe.com.</p><br>
        Warm regards,<br>
        Payroll Team, APDCH<br><br>
        <p>
        Disclaimer:<br>
        This e-mail is confidential.
        It may also be legally privileged.
        If you are not the addressee you may not copy, forward, disclose or use any part of it.
        Internet communications cannot be guaranteed to be timely, secure, error or virus-free.
        The sender does not accept liability for any errors or omissions.
        We maintain strict security standards and procedures to prevent unauthorised access to information about you.</p>";





        //Create a new PHPMailer instance
        $mail = new PHPMailer;
        //Set who the message is to be sent from
        $mail->setFrom($edetails['email'], $from_name);
        //Set who the message is to be sent to
        $mail->addAddress($edetails['email'], $edetails['name']);
        //Set the subject line
        $mail->Subject = $subject_name;
        //Read an HTML message body from an external file, convert referenced images to embedded,
        //convert HTML into a basic plain-text alternative body
        $mail->msgHTML($message);
        //Replace the plain text body with one created manually
        $mail->AltBody = 'This is a plain-text message body';
        //Attach an image file
        $mail->addAttachment($final_file_name);
        //send the message, check for errors
        if (!$mail->send()) {
            echo "Mailer Error: " . $mail->ErrorInfo;
        } else {
            echo "Message sent!";
        }

        }
        }

      }


    }

    /*$sql_query=mysqli_query($GLOBALS["__CIS_MYSQLI"], "INSERT INTO cron_log_tb( c_title, c_status, c_email, updated_dt, updated_by, updated_ip) VALUES
    ( '$c_title', '$c_status', '$c_email', '$a_user_dt', 'Cron', '$a_user_ip') ");*/
}
?>

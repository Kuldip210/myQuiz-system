<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Email Verification</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #e8f3ff; margin: 0; padding: 0;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #e8f3ff; padding: 50px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); padding: 40px; text-align: center;">
                    
                    <!-- Header -->
                    <tr>
                        <td style="font-size: 26px; font-weight: bold; color: #1e3a8a; padding-bottom: 20px;">
                            Welcome to MyQuiz System!
                        </td>
                    </tr>

                    <!-- Divider -->
                    <tr>
                        <td>
                            <hr style="border: none; border-top: 2px solid #bfdbfe; width: 80px; margin: 0 auto 30px;">
                        </td>
                    </tr>

                    <!-- Message -->
                    <tr>
                        <td style="font-size: 16px; color: #374151; line-height: 1.6; padding-bottom: 20px;">
                            Thank you for signing up! We’re excited to have you on board.  
                            Please verify your email address to complete your registration.
                        </td>
                    </tr>

                    <tr>
                        <td style="font-size: 16px; color: #374151; line-height: 1.6; padding-bottom: 30px;">
                            Click the button below to verify your email and activate your account.
                        </td>
                    </tr>

                    <!-- Button -->
                    <tr>
                        <td>
                            <a href="{{$link}}" 
                               style="display: inline-block; padding: 14px 36px; font-size: 16px; color: #ffffff; background-color: #3b82f6; border-radius: 8px; text-decoration: none; font-weight: bold; box-shadow: 0 4px 10px rgba(59,130,246,0.3); transition: background-color 0.3s ease;">
                               Verify Email
                            </a>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="font-size: 13px; color: #9ca3af; padding-top: 30px;">
                            If you did not sign up for this account, you can safely ignore this email.
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>

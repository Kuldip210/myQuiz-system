<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Password Reset - Quiz System</title>
</head>
<body style="font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f6f8; margin: 0; padding: 0;">

  <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f6f8; padding: 40px 0;">
    <tr>
      <td align="center">
        <table width="500" cellpadding="0" cellspacing="0" style="background: #ffffff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden;">
          <tr>
            <td align="center" style="background-color: #007BFF; padding: 20px;">
              <h1 style="color: #ffffff; margin: 0; font-size: 24px;">Quiz System</h1>
            </td>
          </tr>
          <tr>
            <td style="padding: 30px 40px; color: #333333;">
              <h2 style="font-size: 20px; margin-bottom: 15px;">Hey User 👋</h2>
              <p style="font-size: 16px; line-height: 1.6;">
                We received a request to reset your password for your Quiz System account.
                Please click the button below to proceed:
              </p>

              <div style="text-align: center; margin: 30px 0;">
                <a href="{{$link}}" style="background-color: #007BFF; color: #ffffff; text-decoration: none; padding: 12px 25px; border-radius: 6px; font-size: 16px; display: inline-block;">
                  Reset Password
                </a>
              </div>

              <p style="font-size: 14px; color: #555555; line-height: 1.6;">
                If you didn’t request a password reset, you can safely ignore this email.  
                The link will expire soon for your security.
              </p>
            </td>
          </tr>
          <tr>
            <td align="center" style="background-color: #f1f1f1; padding: 15px;">
              <p style="margin: 0; font-size: 13px; color: #777777;">
                &copy; {{ date('Y') }} Quiz System. All rights reserved.
              </p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>

</body>
</html>

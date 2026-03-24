<!doctype html>
<html lang="en">
  <head>
    <title>{{ config('app.name') }}</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width">
  </head>

  <body style="margin:0; padding:0; background-color:#f4f4f4; font-family:Arial, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f4f4; padding:20px 0;">
      <tr>
        <td align="center">

          <table width="560" cellpadding="0" cellspacing="0" style="background:#ffffff; padding:22px 26px; border-radius:6px;">
            
            <!-- Title -->
            <tr>
              <td style="font-size:17px; font-weight:bold; padding-bottom:8px; color:#333;">
                {{ $subject }}
              </td>
            </tr>

            <!-- Greeting -->
            <tr>
              <td style="font-size:14px; line-height:1.55; padding-bottom:12px; color:#444;">
                Hi {{ $user->name }},
              </td>
            </tr>

            <!-- Message -->
            <tr>
              <td style="font-size:14px; line-height:1.55; padding-bottom:12px; color:#444;">
                We’re glad to have you with us.  
                Please verify your email by clicking the link below:
              </td>
            </tr>

            <!-- Verification Link -->
            <tr>
              <td style="font-size:14px; line-height:1.55; padding-bottom:16px; word-break:break-all;">
                <a href="{{ $url }}" target="_blank" style="color:#1a73e8; text-decoration:none;">
                  {{ $url }}
                </a>
              </td>
            </tr>

            <!-- Additional Info -->
            <tr>
              <td style="font-size:14px; line-height:1.55; padding-bottom:16px; color:#444;">
                After verifying your email, you’ll be able to log in to your account.
              </td>
            </tr>

            <!-- Signature -->
            <tr>
              <td style="font-size:14px; line-height:1.55; color:#444;">
                Best regards,<br>
                {{ config('app.name') }}
              </td>
            </tr>

          </table>

        </td>
      </tr>
    </table>

  </body>
</html>

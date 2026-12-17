<!DOCTYPE html>
<html>
<body style="font-family: 'Plus Jakarta Sans', sans-serif; background-color: #071B52; color: #ffffff; padding: 30px; border-radius: 20px;">
    <div style="max-width: 600px; margin: auto; background: rgba(255, 255, 255, 0.05); padding: 40px; border-radius: 24px; border: 1px solid rgba(0, 168, 232, 0.25);">
        <h2 style="color: #00A8E8; text-align: center;">Welcome to Medico, {{ $user->name }}!</h2>
        <p>Your registration on the <strong>Medico Advanced Diagnostic Platform</strong> has been successfully completed.</p>
        <p>We hope that you will be able to manage your health and pharmacy needs efficiently using our services.</p>
        
        <div style="margin-top: 30px; text-align: center;">
            <a href="{{ url('/login') }}" style="background: #00A8E8; color: white; padding: 12px 25px; text-decoration: none; border-radius: 12px; font-weight: bold;">Login to Medico</a>
        </div>
        
        <p style="margin-top: 30px; font-size: 12px; color: #94a3b8;">If you did not create this account, please ignore this email.</p>
    </div>
</body>
</html>
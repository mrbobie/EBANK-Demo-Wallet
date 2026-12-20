EBANK - Demo Digital Wallet (PHP + MySQL)

SETUP
1. Install XAMPP.
2. Copy the EBANK folder into C:\xampp\htdocs\
3. Open XAMPP Control Panel and start Apache and MySQL.
4. Open http://localhost/phpmyadmin
5. Click Import, choose ebank.sql from this folder, then click Import/Go.
6. Open http://localhost/EBANK in your browser.
7. Create an account and log in.

NOTES
- This is an educational/demo wallet. It does not connect to banks, e-money providers, mobile networks, or billers.
- Cash in/out, load and bills are simulated only. Never use real money or real customer data.
- Phone number is used as the login identifier. No SMS OTP is implemented in this starter.
- Actual SMS OTP needs an SMS provider and server-side verification integration.
- For a real financial service, do not deploy this starter as-is; security, compliance, licensing, audits and authorized payment integrations are required.
- Default XAMPP MySQL credentials are often username root and blank password. If yours differs, edit database.php.

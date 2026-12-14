# RTRW-Net Billing System

The web app connects to MikroTik RouterOS through its API service (default TCP port 8728).

## MikroTik profiles

Open **Profile** after connecting a router to create, edit, or remove PPPoE and Hotspot profiles. Upload and download limits are set with Mbps/Kbps sliders and saved to RouterOS. The built-in `default` profile is protected, and profiles assigned to accounts cannot be deleted. Accounts and Hotspot vouchers use the profiles currently listed by the router; profile bandwidth is managed from the Profile screen.

The application server needs PHP with socket support and write access to the system temporary directory for the active router session.

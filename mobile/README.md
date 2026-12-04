# QUIZIN mobile development

## Run on a physical Android phone

1. Connect the phone and development computer to the same Wi-Fi.
2. Start Laravel from `backend` so it accepts connections from the local
   network:

   ```powershell
   php artisan serve --host=0.0.0.0 --port=8000
   ```

3. From `mobile`, run Flutter with the computer's current Wi-Fi IPv4 address:

   ```powershell
   flutter run --dart-define=API_BASE_URL=http://<LAN-IP>:8000/api
   ```

For example, use `http://10.26.241.42:8000/api` while the computer's Wi-Fi
address is `10.26.241.42`. If the address changes, rebuild/re-run with the new
address. Windows Firewall must allow TCP port `8000` from the local subnet on
Wi-Fi.

The Android emulator uses `http://10.0.2.2:8000/api` by default. That address
does not work for a physical phone. Port `8443` is reserved for the HTTPS web
version; the Android app continues to use port `8000`.

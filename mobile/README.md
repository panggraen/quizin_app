# QUIZIN mobile development

## Run on a physical Android phone

1. Connect the phone and development computer to the same Wi-Fi.
2. Start Laravel from `backend` so it accepts connections from the local
   network:

   ```powershell
   php artisan serve --host=0.0.0.0 --port=8000
   ```
3. From `mobile`, start the app with the helper script. It detects the
   computer's current Wi-Fi IPv4 address each time, so it does not need to be
   edited when the Wi-Fi address changes:

   ```powershell
   powershell -NoProfile -ExecutionPolicy Bypass -File .\tool\run_on_wifi.ps1
   ```

The script selects the active Wi-Fi IPv4 address and passes it to Flutter as
`API_BASE_URL`, and targets the connected Android phone. If more than one
Android device is connected, add `-DeviceId <ID>`. Windows Firewall must allow
TCP port `8000` from the local subnet on Wi-Fi.

The Android emulator uses `http://10.0.2.2:8000/api` by default. That address
does not work for a physical phone. Port `8443` is reserved for the HTTPS web
version; the Android app continues to use port `8000`.

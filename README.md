# Firebase WordPress Login
A lightweight, dependency-free WordPress plugin that seamlessly integrates Firebase Authentication (Google, Facebook, etc.) into your WordPress site.
This plugin is designed to be as easy to install as possible. Unlike other Firebase plugins that require Composer, the Google PHP API Client, or the heavy Firebase Admin SDK, this plugin verifies tokens natively using the Firebase Identity Toolkit REST API. 
This means you can simply upload the zip file to WordPress, enter your Firebase credentials, and you're good to go!
## Features
- **No Composer Required:** 100% plug-and-play. No complex server setups or dependencies needed.
- **Native WP Login:** Automatically injects the Firebase Social Login buttons into the default `wp-login.php` and `wp-register.php` screens.
- **WooCommerce Ready:** Automatically injects login buttons into the WooCommerce "My Account" page and the Checkout page.
- **Ultimate Member Support:** Automatically detects Ultimate Member pages and injects the Firebase buttons natively into the `[ultimatemember form_id="login"]` and register shortcodes.
- **Auto User Sync:** If a user logs in via Firebase (e.g., Google or Facebook) and doesn't exist in your WordPress database, an account is automatically generated for them and their WordPress session is securely authenticated.
## Installation
1. Download the `firebase-wp-login` folder as a `.zip` file.
2. Go to your WordPress Admin Dashboard -> **Plugins** -> **Add New** -> **Upload Plugin**.
3. Upload the zip file and click **Install Now**.
4. Click **Activate Plugin**.
## Configuration
1. In your WordPress Admin Dashboard, navigate to **Settings** -> **Firebase Login**.
2. Go to your [Firebase Console](https://console.firebase.google.com/) and open your project.
3. If you haven't already, add a **Web App** to your project to get your Firebase configuration configuration.
4. From your Firebase Project Settings, copy and paste the following into the WordPress settings page:
   - `API Key`
   - `Auth Domain`
   - `Project ID`
   - `App ID`
5. Ensure you have enabled your desired Sign-In Providers (like Google) in the **Authentication -> Sign-in method** tab in Firebase.
6. (Important) If you are testing locally or on a custom domain, ensure your WordPress site's domain is added to the **Authorized domains** list in the Firebase Authentication settings.
## How it works
1. The plugin enqueues the lightweight `firebase-app-compat.js` and `firebase-auth-compat.js` libraries.
2. It renders a "Sign in with Google" button on supported WordPress, WooCommerce, and Ultimate Member forms.
3. When clicked, it triggers the Firebase popup.
4. Once authenticated by Firebase, it retrieves a secure ID token and sends it to the WordPress backend via AJAX.
5. The WordPress backend verifies the token directly with Google's REST API.
6. If valid, the user's email is checked against the WordPress database. If they exist, they are logged in using `wp_set_auth_cookie()`. If they do not, an account is automatically provisioned for them.
## Roadmap & Customization
Currently, the plugin renders a default CSS-styled "Sign in with Google" button. If you wish to enable Facebook, Twitter, or Apple login, you can easily modify `/assets/firebase-auth.js` to add the additional Javascript provider buttons. 
## License
GPL-2.0+

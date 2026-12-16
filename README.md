# ClientFlow – Service Request Manager

A WordPress plugin that allows visitors to submit service enquiries through a frontend form and helps website administrators manage those enquiries from the WordPress dashboard.

## Features

- **Frontend enquiry form** displayed with the `[clientflow_form]` shortcode.
- **Service selection** for Website Design, WordPress Development, Website Maintenance, and Other.
- **Server-side form processing** through WordPress's `admin-post.php` endpoint.
- **Input validation and sanitization** before saving submitted information.
- **Nonce verification** to help protect the form against unauthorized submissions.
- **Honeypot field** as a simple spam-trap technique.
- **Custom Post Type** (`cfr_request`) to store enquiries in the WordPress dashboard.
- **Admin request management** with custom columns for useful enquiry details.
- **Notification settings** to choose the recipient email and enable or disable notifications.
- **Email notifications** using WordPress's `wp_mail()` function.
- **Frontend stylesheet** for the enquiry form.

## Project Status

**Version:** 1.0.0

This is a learning project built to practise common WordPress plugin development concepts. The current version focuses on collecting, storing, and managing service enquiries.

## Requirements

- WordPress
- PHP version supported by your WordPress installation
- A local WordPress environment or a live WordPress website

For local development on Windows, you can use XAMPP with WordPress installed in its `htdocs` directory.

## Installation

### Option 1: Install manually

1. Download or clone this repository.
2. Copy the `clientflow-service-requests` folder into your WordPress installation's `wp-content/plugins/` directory.
3. In the WordPress dashboard, go to **Plugins → Installed Plugins**.
4. Find **ClientFlow – Service Request Manager** and click **Activate**.
5. Create or edit a WordPress page.
6. Add the shortcode below to the page:

   ```text
   [clientflow_form]
   ```

7. Publish or update the page and open it on your website.

### Option 2: Clone with Git

Open a terminal in your WordPress plugins directory and run:

```bash
git clone https://github.com/YOUR-USERNAME/clientflow-service-requests.git
```

Replace `YOUR-USERNAME` with your GitHub username. Then activate the plugin from the WordPress dashboard.

## Usage

### Display the form

Add this shortcode to any page or post where you want visitors to submit a service enquiry:

```text
[clientflow_form]
```

The form collects:

- Name
- Email address
- Phone number (optional)
- Requested service
- Project message

### Manage submitted enquiries

After activation, open the WordPress dashboard and find **ClientFlow Requests** (the exact menu label is defined by the plugin's custom post type labels).

Submitted enquiries are stored as the `cfr_request` custom post type. Administrators can open an enquiry to review its saved information.

### Configure email notifications

1. In the WordPress dashboard, go to **Settings → ClientFlow**.
2. Enter the email address that should receive new enquiry notifications.
3. Enable or disable the notification checkbox.
4. Click **Save Settings**.

The plugin uses WordPress's `wp_mail()` function to send notifications.

> **Local development note:** XAMPP does not automatically provide a working email delivery service in every setup. If emails are not arriving during local testing, configure an SMTP service/plugin and check the recipient's Spam/Junk folder. A successful `wp_mail()` return value means WordPress accepted the message for sending; it does not guarantee that it reached the inbox.

## Project Structure

```text
clientflow-service-requests/
│
├── clientflow-service-requests.php
│
├── includes/
│   ├── class-cfr-post-type.php
│   ├── class-cfr-form-handler.php
│   ├── class-cfr-shortcode.php
│   ├── class-cfr-admin.php
│   └── class-cfr-settings.php
│
├── assets/
│   └── css/
│       └── frontend.css
│
├── README.md
├── readme.txt
└── .gitignore
```

### Main plugin file

`clientflow-service-requests.php`

- Contains the WordPress plugin header.
- Defines the plugin version, directory, and URL constants.
- Loads the PHP class files.
- Enqueues frontend assets.
- Starts the plugin classes.
- Registers activation and deactivation hooks.

### `includes/class-cfr-post-type.php`

Registers the `cfr_request` custom post type used to store service enquiries in the dashboard.

### `includes/class-cfr-form-handler.php`

Processes submitted forms. This is where form data should be checked, sanitized, validated, saved, and where notification emails are triggered.

### `includes/class-cfr-shortcode.php`

Registers the `[clientflow_form]` shortcode and outputs the frontend enquiry form.

### `includes/class-cfr-admin.php`

Customizes the WordPress dashboard experience for managing submitted enquiries, including the additional list columns and enquiry details.

### `includes/class-cfr-settings.php`

Creates the **Settings → ClientFlow** page. It registers the notification email and notification enable/disable option using the WordPress Settings API.

### `assets/css/frontend.css`

Contains the styles for the frontend enquiry form.

## Security Practices

The project uses several common WordPress security practices:

- **Direct-access protection:** checks `ABSPATH` before loading plugin files directly.
- **Nonce verification:** the form includes a WordPress nonce; the form handler should verify it before processing the request.
- **Sanitization:** submitted values should be cleaned with suitable WordPress functions before being stored.
- **Validation:** values such as email addresses and required fields should be checked on the server.
- **Escaping:** output should be escaped for its context, such as using `esc_html()`, `esc_attr()`, and `esc_url()`.
- **Capability checks:** dashboard actions and settings pages should be restricted to users with the required permissions.
- **Honeypot:** the hidden honeypot field helps identify basic automated spam submissions.

Security checks must be performed in the server-side handler as well as in the browser. HTML `required` attributes alone are not sufficient validation.

## Testing Checklist

- [ ] Activate the plugin without PHP errors.
- [ ] Add `[clientflow_form]` to a page and confirm that the form appears.
- [ ] Confirm that the frontend stylesheet is loaded.
- [ ] Submit a valid enquiry and confirm that it is saved in the dashboard.
- [ ] Try submitting the form with required fields missing.
- [ ] Try an invalid email address.
- [ ] Confirm that the honeypot field is not visible to normal visitors.
- [ ] Confirm that the service and email details appear correctly in the dashboard list.
- [ ] Open an enquiry and check its saved details.
- [ ] Open **Settings → ClientFlow** and save a valid notification email.
- [ ] Disable notifications and confirm that the handler respects the setting.
- [ ] Enable notifications and test email delivery using a working mail/SMTP configuration.

## WordPress Concepts Practised

- Plugin headers and plugin file structure
- PHP classes and constructors
- WordPress actions and filters
- Shortcodes
- Custom Post Types
- Form handling with `admin-post.php`
- Nonces and capability checks
- Sanitization, validation, and escaping
- WordPress Settings API
- Enqueuing frontend CSS
- WordPress options (`get_option()`, `add_option()`)
- Email notifications with `wp_mail()`
- Activation and deactivation hooks

## Possible Future Improvements

- Add enquiry statuses such as New, In Progress, and Completed.
- Add search and filtering to the enquiries list.
- Add CSV export.
- Add pagination and bulk actions.
- Add rate limiting and stronger spam protection.
- Add automated tests.
- Add translation support.
- Improve the notification email template.

## Contributing

This repository is primarily a learning project. Suggestions, bug reports, and improvements are welcome.

1. Fork the repository.
2. Create a branch for your change.
3. Make and test your changes.
4. Submit a pull request describing what you changed.

## License

This project is licensed under the GNU General Public License v2.0 or later. See the plugin header for the license declaration.

---

**Note:** Update the repository URL in the Git clone instructions after creating your GitHub repository.

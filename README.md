# Wanderlust Smart Link Handler

A lightweight, high-performance WordPress plugin designed for **Wanderlust Wovens**. This plugin ensures that external artisan portfolios and fair-trade reports open in new tabs, keeping your customers within your store's conversion funnel while maintaining a smooth, informed browsing experience.

## ✨ Features

-   **Automated Detection:** Scans posts, pages, and product descriptions for external URLs.
-   **SEO & Security Best Practices:** Automatically injects `target="_blank"` and `rel="noopener noreferrer"`.
-   **Smart Domain Exclusion:** Define specific "safe" domains (like subdomains or affiliate partners) that should behave like internal links.
-   **Visual Indicators:** Optional SVG icon appended to external links to notify users of a site departure.
-   **Performance Optimized:** Executes via server-side PHP filters (`the_content`) to ensure zero impact on Google PageSpeed scores.

## 🚀 Installation

### Via WordPress Dashboard
1. Download the plugin folder as a `.zip` file.
2. Go to **Plugins > Add New** in your WordPress admin.
3. Click **Upload Plugin** and select the `.zip` file.
4. Click **Install Now** and then **Activate**.

### Via FTP/SFTP
1. Upload the `wanderlust-link-handler` folder to the `/wp-content/plugins/` directory.
2. Navigate to the **Plugins** menu in WordPress.
3. Find **Wanderlust Smart Link Handler** and click **Activate**.

## ⚙️ Configuration

1. Go to **Settings > Link Handler** in the WordPress sidebar.
2. **Excluded Domains:** Enter domains you want the plugin to ignore (e.g., `shop.wanderlustwovens.com, instagram.com`). Separate multiple domains with commas.
3. **Show External Icon:** Toggle this to enable/disable the "external link" SVG icon.
4. Click **Save Changes**.

## 🎨 Customization

The plugin adds a `.wl-external-link` class to all modified links. To change the icon color or size to better fit the brand's aesthetic, add the following to your theme's CSS:

```css
/* Example: Changing the icon color to a custom gold brand color */
.wl-external-link::after {
    filter: invert(48%) sepia(79%) saturate(2476%) hue-rotate(33deg) brightness(118%) contrast(119%);
    width: 14px;
    height: 14px;
}

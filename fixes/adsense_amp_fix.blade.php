When dealing with AdSense not rendering properly on AMP (Accelerated Mobile Pages), there are a few steps you can take to troubleshoot and resolve the issue:

1. **AMP Compatibility**: Ensure that your site is fully AMP compliant. Use the [AMP Validator](https://validator.amp.dev/) to check your page for any AMP-specific errors that might be preventing AdSense from rendering.

2. **Correct AdSense Code**: Make sure you are using the correct AMP format of the AdSense code. It should look like this:

   ```html
   <amp-ad
     width="300"
     height="200"
     type="adsense"
     data-ad-client="ca-pub-XXXXXXXXXXXXXXXX"
     data-ad-slot="XXXXXXXXXX"
     data-auto-format="rspv"
     data-full-width="">
     <div overflow=""></div>
   </amp-ad>
   ```

   Ensure you replace `"ca-pub-XXXXXXXXXXXXXXXX"` and `"XXXXXXXXXX"` with your own AdSense client ID and ad slot ID.

3. **Check for Errors in Console**: Review the browser's console for any errors related to AdSense or AMP. Errors there might provide insight into what's going wrong.

4. **Asynchronous JavaScript**: Make sure that any custom JavaScript you are using is AMP-compatible. AMP restricts the use of scripts, so verify that you are not including any non-AMP or synchronous JS.

5. **AMP Ad Policy Compliance**: Review your ad configuration against the [AMP ad policies](https://support.google.com/adsense/answer/9261309?hl=en) to ensure compliance.

6. **Testing with Different Ad Sizes**: If the ad is not rendering at all, try changing the width and height to a standard size like 300x250 to see if it renders. Sometimes custom/adaptive sizes can cause issues.

7. **Configuration in Google AdSense**: Double-check that your AdSense account is set up to serve AMP ads. Sometimes toggling the responsive settings or automatic ads might help.

8. **Use the Correct Extension**: Ensure you have the AMP component script for AdSense included in your `<head>` tag:

   ```html
   <script async custom-element="amp-ad" src="https://cdn.ampproject.org/v0/amp-ad-0.1.js"></script>
   ```

9. **CORS and Secure Origins**: Ensure your AMP pages are served from a secure origin (HTTPS) and that any AdSense resource requests comply with CORS requirements.

10. **Cache and CDN Considerations**: If using a CDN or caching solution, clear the cache to ensure that the latest version of the AMP page is being served.

By following these steps, you should be able to identify the cause of the AdSense block rendering issue on your AMP pages and work towards a resolution. If the problem persists, consider reaching out to Google's support for further assistance.
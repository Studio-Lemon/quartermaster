/**
 * Admin scripts for WP Migrate DB Pro monitoring
 */

(function () {
   'use strict';

   // Only run on the WP Migrate DB Pro page
   const urlParams = new URLSearchParams(window.location.search);
   if (urlParams.get('page') !== 'wp-migrate-db-pro') {
      return;
   }

   /**
     * Process the action buttons element
     * @param {HTMLElement} panelHeader - The #wpmdb-action-buttons element
     */
   function processPanelHeader(panelHeader) {
      // Check if any child contains "Push" (excluding our warning text)
      const children = Array.from(panelHeader.children);

      // Check for Push text, but exclude text from our warning spans
      let hasPush = false;
      children.forEach(child => {
         const clone = child.cloneNode(true);
         // Remove any existing warning spans from the clone before checking
         const warningSpans = clone.querySelectorAll('.destructive-warning-text');
         warningSpans.forEach(span => span.remove());

         const textContent = clone.textContent || '';
         if (textContent.includes('Push')) {
            hasPush = true;
         }
      });

      const isCurrentlyWarning = panelHeader.hasAttribute('data-destructive-warning');

      if (hasPush && !isCurrentlyWarning) {
         // Add warning styling
         panelHeader.style.backgroundColor = '#ee6c6c';
         panelHeader.style.position = 'relative';
         panelHeader.style.color = '#fff';
         panelHeader.style.padding = '10px';
         panelHeader.style.borderRadius = '3px';

         // Find the element with "Push" text and add warning
         children.forEach(child => {
            const clone = child.cloneNode(true);
            const warningSpans = clone.querySelectorAll('.destructive-warning-text');
            warningSpans.forEach(span => span.remove());

            const textContent = clone.textContent || '';
            if (textContent.includes('Push')) {
               const warningText = document.createElement('span');
               warningText.className = 'destructive-warning-text';
               warningText.textContent = ' (this is a destructive action)';
               warningText.style.fontWeight = 'bold';
               warningText.style.marginLeft = '5px';
               warningText.style.position = 'absolute';
               warningText.style.left = '300px';
               warningText.style.top = '21px';
               child.appendChild(warningText);
            }
         });

         // Mark as having warning
         panelHeader.setAttribute('data-destructive-warning', 'true');
      } else if (!hasPush && isCurrentlyWarning) {
         // Remove warning styling
         panelHeader.style.backgroundColor = '';
         panelHeader.style.color = '';
         panelHeader.style.padding = '';
         panelHeader.style.borderRadius = '';

         // Remove warning text spans
         const warningSpans = panelHeader.querySelectorAll('.destructive-warning-text');
         warningSpans.forEach(span => span.remove());

         // Remove the warning attribute
         panelHeader.removeAttribute('data-destructive-warning');
      }
   }

   /**
    * Initialize the monitoring
    */
   function init() {
      // Look for existing #wpmdb-action-buttons elements
      const panelHeaders = document.querySelectorAll('#wpmdb-action-buttons');
      panelHeaders.forEach(processPanelHeader);

      // Set up MutationObserver to watch for dynamically added content
      const observer = new MutationObserver((mutations) => {
         mutations.forEach((mutation) => {
            mutation.addedNodes.forEach((node) => {
               // Check if the added node is the action buttons
               if (node.nodeType === Node.ELEMENT_NODE) {
                  if (node.id === 'wpmdb-action-buttons') {
                     processPanelHeader(node);
                  }
                  // Also check if any children of the added node are action buttons
                  const childPanels = node.querySelectorAll && node.querySelectorAll('#wpmdb-action-buttons');
                  if (childPanels && childPanels.length > 0) {
                     childPanels.forEach(processPanelHeader);
                  }
               }
            });

            // Watch for changes within existing action buttons element
            if (mutation.target.id === 'wpmdb-action-buttons') {
               processPanelHeader(mutation.target);
            }
         });
      });

      // Start observing the document body for changes
      observer.observe(document.body, {
         childList: true,
         subtree: true,
         characterData: true
      });

      // Also observe specific panel-header-wrap elements if they already exist
      panelHeaders.forEach((panelHeader) => {
         observer.observe(panelHeader, {
            childList: true,
            subtree: true,
            characterData: true
         });
      });
   }

   // Initialize when DOM is ready
   if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', init);
   } else {
      init();
   }

})();

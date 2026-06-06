(function () {
  "use strict";

  // Disabled: these PHP pages rely on page-local scripts and plugin assets
  // that must run during a normal full-page navigation.
  return;

  // PJAX for Admin pages: loads target PHP page via fetch, swaps main container,
  // updates title + URL, then runs page scripts placed after .wrapper.

  var isEnabled =
    document.body &&
    window.fetch &&
    window.DOMParser &&
    window.history &&
    window.history.pushState;
  if (!isEnabled) return;

  var isNavigating = false;
  var activeRequestController = null;

  function getMainContainer(root) {
    // Most admin pages use: .main-panel > .container
    return (
      root.querySelector(".main-panel > .container") ||
      root.querySelector(".main-panel .container")
    );
  }

  function shouldInterceptLink(anchor) {
    if (!anchor) return false;
    if (anchor.hasAttribute("download")) return false;
    if (
      anchor.getAttribute("target") &&
      anchor.getAttribute("target") !== "_self"
    )
      return false;

    var href = anchor.getAttribute("href");
    if (!href) return false;

    // Skip collapse toggles and hash links
    if (anchor.hasAttribute("data-bs-toggle")) return false;
    if (href.charAt(0) === "#") return false;

    // Skip JS pseudo links
    if (href.indexOf("javascript:") === 0) return false;

    // Only handle same-origin navigations
    var url;
    try {
      url = new URL(href, window.location.href);
    } catch (e) {
      return false;
    }

    if (url.origin !== window.location.origin) return false;

    // Only for admin folder pages (e.g. /APK_KAS/admin/*.php)
    // If the current page is already an admin page, relative links like "manage_admin.php" resolve into /admin/.
    // We still guard by pathname containing "/admin/".
    if (url.pathname.indexOf("/admin/") === -1) return false;

    // Skip logout
    if (url.pathname.indexOf("/auth/logout.php") !== -1) return false;

    // Skip calendar for now (it has body-level modals + external deps)
    if (url.pathname.match(/\/admin\/calendar\.php$/)) return false;

    return true;
  }

  function setSidebarActiveByUrl(url) {
    var filename = url.pathname.split("/").pop();
    if (!filename) return;

    var sidebar = document.querySelector(".sidebar");
    if (!sidebar) return;

    // Clear previous states
    sidebar.querySelectorAll("li.active").forEach(function (li) {
      li.classList.remove("active");
    });
    sidebar.querySelectorAll(".collapse.show").forEach(function (el) {
      el.classList.remove("show");
    });

    // Find matching link
    var links = sidebar.querySelectorAll("a[href]");
    var matched = null;
    links.forEach(function (a) {
      var href = a.getAttribute("href");
      if (!href || href.charAt(0) === "#") return;
      try {
        var linkUrl = new URL(href, window.location.href);
        if (linkUrl.pathname.split("/").pop() === filename) {
          matched = a;
        }
      } catch (e) {
        // ignore
      }
    });

    if (!matched) return;

    var leafLi = matched.closest("li");
    if (leafLi) leafLi.classList.add("active");

    // Expand parent collapse and mark parent nav-item active
    var collapse = matched.closest(".collapse");
    if (collapse) {
      collapse.classList.add("show");
      var parentNavItem = collapse.closest("li.nav-item");
      if (parentNavItem) parentNavItem.classList.add("active");
    } else {
      // top-level item
      var topNavItem = matched.closest("li.nav-item");
      if (topNavItem) topNavItem.classList.add("active");
    }
  }

  function runPageScriptsFromResponse(doc) {
    // Execute inline scripts that are placed AFTER the .wrapper element.
    // This avoids rerunning footer/logout scripts that live inside the wrapper.
    var body = doc.body;
    if (!body) return;

    var wrapper = body.querySelector(".wrapper");
    if (!wrapper) return;

    var foundWrapper = false;
    var nodes = Array.prototype.slice.call(body.childNodes);

    for (var i = 0; i < nodes.length; i++) {
      var node = nodes[i];
      if (node === wrapper) {
        foundWrapper = true;
        continue;
      }
      if (!foundWrapper) continue;

      if (node.nodeType === 1 && node.tagName === "SCRIPT") {
        // Only inline scripts; avoid duplicating core external scripts
        if (node.src && node.src.length) continue;

        var inlineCode = node.textContent || "";
        if (!inlineCode.trim()) continue;

        // Basic safety: skip scripts that obviously only handle logout
        if (
          inlineCode.indexOf("logout-link") !== -1 ||
          inlineCode.toLowerCase().indexOf("logout") !== -1
        ) {
          continue;
        }

        var s = document.createElement("script");
        s.type = "text/javascript";
        s.text = inlineCode;
        document.body.appendChild(s);
        document.body.removeChild(s);
      }
    }
  }

  function loadUrl(url, options) {
    options = options || {};

    if (isNavigating) return;
    isNavigating = true;

    if (activeRequestController) {
      try {
        activeRequestController.abort();
      } catch (e) {
        // ignore
      }
    }

    activeRequestController = new AbortController();

    return fetch(url.toString(), {
      method: "GET",
      headers: {
        "X-Admin-PJAX": "1",
      },
      signal: activeRequestController.signal,
      credentials: "same-origin",
    })
      .then(function (res) {
        // If the server redirects (e.g., to login), fall back to full navigation.
        if (res.redirected) {
          window.location.href = res.url;
          return null;
        }
        if (!res.ok) {
          window.location.href = url.toString();
          return null;
        }
        return res.text();
      })
      .then(function (html) {
        if (!html) return;

        var parser = new DOMParser();
        var doc = parser.parseFromString(html, "text/html");

        // If it looks like we got a login page, do a full redirect
        var loginForm = doc.querySelector(
          'form[action*="login"], form[action*="Login"], input[type="password"]'
        );
        if (
          loginForm &&
          doc.querySelector("title") &&
          /login/i.test(doc.querySelector("title").textContent || "")
        ) {
          window.location.href = url.toString();
          return;
        }

        var newContainer = getMainContainer(doc);
        var currentContainer = getMainContainer(document);

        if (!newContainer || !currentContainer) {
          window.location.href = url.toString();
          return;
        }

        // Swap container
        currentContainer.replaceWith(newContainer);

        // Update title
        var newTitle = doc.querySelector("title");
        if (newTitle && newTitle.textContent) {
          document.title = newTitle.textContent;
        }

        // Push state
        if (options.push !== false) {
          window.history.pushState({ adminPjax: true }, "", url.toString());
        }

        // Update active sidebar state
        setSidebarActiveByUrl(url);

        // Run page scripts placed after wrapper
        runPageScriptsFromResponse(doc);

        // Let any libraries react
        try {
          window.dispatchEvent(new Event("pjax:complete"));
        } catch (e) {
          // ignore
        }
      })
      .catch(function (err) {
        if (err && err.name === "AbortError") return;
        window.location.href = url.toString();
      })
      .finally(function () {
        isNavigating = false;
      });
  }

  // Intercept clicks in sidebar
  document.addEventListener(
    "click",
    function (e) {
      var a = e.target;
      while (a && a !== document.body) {
        if (a.tagName === "A") break;
        a = a.parentElement;
      }
      if (!a || a.tagName !== "A") return;

      if (!shouldInterceptLink(a)) return;

      e.preventDefault();
      var url = new URL(a.getAttribute("href"), window.location.href);
      loadUrl(url, { push: true });
    },
    true
  );

  // Handle back/forward
  window.addEventListener("popstate", function () {
    loadUrl(new URL(window.location.href), { push: false });
  });
})();

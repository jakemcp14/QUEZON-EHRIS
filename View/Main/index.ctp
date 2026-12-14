<!DOCTYPE html>
<html>

<head>
	<title>Electronic Human Resource Management Information System | QUEZON</title>
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/scrollbar/jquery.mCustomScrollbar.css">
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/angular-loading/loading-bar.css">
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/enterprise.css">
	<link rel="icon" href="<?php echo $this->base ?>/assets/img/logo_url.png">
	<script>
		var base = '<?php echo $base ?>';
		var api = '<?php echo $api  ?>';
		var tmp = '<?php echo $tmp  ?>';
	</script>
	<script type="text/javascript" src="<?php echo $this->base ?>/assets/plugins/jquery/jquery.min.js"></script>

	<base href="<?php echo $this->base ?>/">
</head>

<body ng-app="ecms">
	<button type="button" id="enterprise-sidebar-toggle" class="enterprise-sidebar-toggle" aria-label="Toggle navigation">
		<i class="fa fa-bars"></i>
	</button>
	<button type="button" id="enterprise-sidebar-collapse" class="enterprise-sidebar-collapse" aria-label="Collapse navigation" aria-expanded="true">
		<i class="fa fa-angle-left"></i>
	</button>
	<div id="enterprise-sidebar-overlay" class="enterprise-sidebar-overlay"></div>

	<?php if ($currentUser['Role']['code'] == 'employee') { ?>

		<?php echo $this->element('self_service') ?>

	<?php } else if ($currentUser['Role']['code'] == 'dtr-recorder') { ?>

	<?php } else if ($currentUser['Role']['code'] == 'External') { ?>

		<?php echo $this->element('register') ?>

	<?php } else { ?>

		<?php echo $this->element('navbar') ?>

	<?php } ?>

	<div class="main">
		<div class="enterprise-content">
			<div style="padding: 5px">
				<button id="btn-back" type="button" onclick="history.back()" class="btn btn-danger btn-min" title="Go back one page">
					<i class="fa fa-arrow-left"></i>
				</button>
				<button id="btn-forward" type="button" onclick="history.forward()" class="btn btn-primary btn-min" title="Go forward one page">
					<i class="fa fa-arrow-right"></i>
				</button>
			</div>
			<div ng-view>

			</div>
		</div>
	</div>

	<?php echo $this->element('angularjs') ?>
	<?php echo $this->element('scripts') ?>
	<?php echo $this->fetch('extrajs') ?>
	<script type="text/javascript">
		(function () {
			var body = document.body;
			var toggle = document.getElementById('enterprise-sidebar-toggle');
			var collapseToggle = document.getElementById('enterprise-sidebar-collapse');
			var overlay = document.getElementById('enterprise-sidebar-overlay');
			function closeSidebar() { body.classList.remove('enterprise-sidebar-open'); }
			function setSubmenuOpen(item, open) {
				var submenu = item.querySelector('.dropdown-menu');
				if (!submenu) { return; }
				if (submenu._transitionFrame) {
					window.cancelAnimationFrame(submenu._transitionFrame);
				}
				if (submenu._revealFrame) {
					window.cancelAnimationFrame(submenu._revealFrame);
					submenu._revealFrame = null;
					var sidebar = item.closest('.header');
					if (sidebar) {
						sidebar.classList.remove('enterprise-submenu-revealing');
					}
				}
				if (submenu._transitionTimer) {
					window.clearTimeout(submenu._transitionTimer);
				}
				if (submenu._transitionHandler) {
					submenu.removeEventListener('transitionend', submenu._transitionHandler);
				}
				var currentHeight = submenu.getBoundingClientRect().height;
				submenu.style.overflow = 'hidden';
				submenu.style.height = currentHeight + 'px';
				item.classList.toggle('open', open);
				submenu.classList.toggle('open', open);
				submenu.classList.toggle('closed', !open);
				submenu.offsetHeight;

				var finishTransition = function (event) {
					if (event && (event.target !== submenu || event.propertyName !== 'height')) { return; }
					if (submenu._transitionHandler !== finishTransition) { return; }
					submenu.removeEventListener('transitionend', finishTransition);
					window.clearTimeout(submenu._transitionTimer);
					submenu._transitionHandler = null;
					submenu._transitionTimer = null;
					if (item.classList.contains('open')) {
						submenu.style.height = 'auto';
						submenu.style.overflow = 'visible';
					} else {
						submenu.style.height = '';
						submenu.style.overflow = '';
					}
				};
				submenu._transitionHandler = finishTransition;
				submenu.addEventListener('transitionend', finishTransition);
				submenu._transitionTimer = window.setTimeout(finishTransition, 380);
				submenu._transitionFrame = window.requestAnimationFrame(function () {
					submenu._transitionFrame = null;
					submenu.style.height = open ? submenu.scrollHeight + 'px' : '0px';
				});
				if (open) {
					revealSubmenu(item);
				}
			}
			function revealSubmenu(item) {
				var sidebar = item.closest('.header');
				var submenu = item.querySelector('.dropdown-menu');
				if (!sidebar || !submenu) { return; }
				if (submenu._revealFrame) {
					window.cancelAnimationFrame(submenu._revealFrame);
				}
				sidebar.classList.add('enterprise-submenu-revealing');
				var keepSubmenuVisible = function () {
					submenu._revealFrame = null;
					if (!item.classList.contains('open')) {
						sidebar.classList.remove('enterprise-submenu-revealing');
						return;
					}
					var sidebarBounds = sidebar.getBoundingClientRect();
					var submenuBounds = submenu.getBoundingClientRect();
					var topLimit = sidebarBounds.top + 12;
					var bottomLimit = sidebarBounds.bottom - 12;
					if (submenuBounds.bottom > bottomLimit) {
						sidebar.scrollTop += submenuBounds.bottom - bottomLimit;
					} else if (submenuBounds.top < topLimit) {
						sidebar.scrollTop -= topLimit - submenuBounds.top;
					}
					if (submenu.style.height !== 'auto') {
						submenu._revealFrame = window.requestAnimationFrame(keepSubmenuVisible);
					} else {
						sidebar.classList.remove('enterprise-submenu-revealing');
					}
				};
				submenu._revealFrame = window.requestAnimationFrame(keepSubmenuVisible);
			}
			function syncOpenMenuToRoute() {
				var currentRoute = window.location.hash.split('?')[0].replace(/^#/, '');
				if (currentRoute.charAt(0) !== '/') {
					currentRoute = '/' + currentRoute;
				}
				currentRoute = currentRoute.replace(/\/+$/, '') || '/';

				var submenuLinks = document.querySelectorAll('.header .navbar-nav .dropdown-menu a[href^="#"]');
				var matchedItem = null;
				var matchedLength = 0;
				for (var i = 0; i < submenuLinks.length; i++) {
					var linkRoute = submenuLinks[i].getAttribute('href').split('?')[0].replace(/^#/, '');
					if (linkRoute.charAt(0) !== '/') {
						linkRoute = '/' + linkRoute;
					}
					linkRoute = linkRoute.replace(/\/+$/, '') || '/';
					if ((currentRoute === linkRoute || currentRoute.indexOf(linkRoute + '/') === 0) && linkRoute.length > matchedLength) {
						matchedItem = submenuLinks[i].closest('.dropdown-menu').parentNode;
						matchedLength = linkRoute.length;
					}
				}
				if (!matchedItem) { return; }

				var siblingItems = matchedItem.parentNode.children;
				for (var j = 0; j < siblingItems.length; j++) {
					if (siblingItems[j] !== matchedItem) {
						if (siblingItems[j].classList.contains('open')) {
							setSubmenuOpen(siblingItems[j], false);
						}
						var siblingToggle = siblingItems[j].firstElementChild;
						if (siblingToggle && siblingToggle.classList.contains('dropdown-toggle')) {
							siblingToggle.setAttribute('aria-expanded', 'false');
						}
					}
				}

				var matchedSubmenu = matchedItem.querySelector('.dropdown-menu');
				if (!matchedItem.classList.contains('open') || (matchedSubmenu && matchedSubmenu.classList.contains('closed'))) {
					setSubmenuOpen(matchedItem, true);
				}
				var menuToggle = matchedItem.firstElementChild;
				if (menuToggle && menuToggle.classList.contains('dropdown-toggle')) {
					menuToggle.setAttribute('aria-expanded', 'true');
				}
			}
			function setSidebarCollapsed(collapsed, savePreference) {
				body.classList.toggle('enterprise-sidebar-collapsed', collapsed);
				if (collapseToggle) {
					collapseToggle.setAttribute('aria-expanded', String(!collapsed));
					collapseToggle.setAttribute('aria-label', collapsed ? 'Expand navigation' : 'Collapse navigation');
					collapseToggle.title = collapsed ? 'Expand navigation' : 'Collapse navigation';
					collapseToggle.innerHTML = '<i class="fa fa-bars"></i>';
				}
				var links = document.querySelectorAll('.header .navbar-nav > li > a');
				for (var i = 0; i < links.length; i++) {
					var label = links[i].querySelector('.menu-label');
					if (!label) {
						for (var j = 0; j < links[i].children.length; j++) {
							if (!links[i].children[j].classList.contains('menu-icon')) {
								label = links[i].children[j];
								break;
							}
						}
					}
					if (collapsed && label) {
						links[i].title = label.textContent.trim();
					} else {
						links[i].removeAttribute('title');
					}
				}
				if (savePreference) {
					try {
						localStorage.setItem('enterprise-sidebar-collapsed', String(collapsed));
					} catch (error) {
						console.warn('Unable to save the navigation state.', error);
					}
				}
			}
			try {
				var savedSidebarState = localStorage.getItem('enterprise-sidebar-collapsed');
				setSidebarCollapsed(savedSidebarState === null || savedSidebarState === 'true', false);
			} catch (error) {
				console.warn('Unable to restore the navigation state.', error);
			}
			if (toggle) {
				toggle.addEventListener('click', function () {
					body.classList.toggle('enterprise-sidebar-open');
				});
			}
			if (collapseToggle) {
				collapseToggle.addEventListener('click', function () {
					setSidebarCollapsed(!body.classList.contains('enterprise-sidebar-collapsed'), true);
				});
			}
			var navigationToggles = document.querySelectorAll('.header .navbar-nav > li > a.dropdown-toggle');
			for (var i = 0; i < navigationToggles.length; i++) {
				navigationToggles[i].addEventListener('click', function (event) {
					event.preventDefault();
					event.stopPropagation();
					var parentItem = this.parentNode;
					var submenu = parentItem.querySelector('.dropdown-menu');
					var wasOpen = parentItem.classList.contains('open') && submenu && !submenu.classList.contains('closed');
					var navigation = parentItem.parentNode;
					var siblingItems = navigation.children;
					for (var j = 0; j < siblingItems.length; j++) {
						if (siblingItems[j] !== parentItem) {
							if (siblingItems[j].classList.contains('open')) {
								setSubmenuOpen(siblingItems[j], false);
							}
							var siblingToggle = siblingItems[j].firstElementChild;
							if (siblingToggle && siblingToggle.classList.contains('dropdown-toggle')) {
								siblingToggle.setAttribute('aria-expanded', 'false');
							}
						}
					}
					if (body.classList.contains('enterprise-sidebar-collapsed')) {
						setSidebarCollapsed(false, true);
					}
					setSubmenuOpen(parentItem, !wasOpen);
					this.setAttribute('aria-expanded', String(!wasOpen));
				});
			}
			window.addEventListener('hashchange', syncOpenMenuToRoute);
			syncOpenMenuToRoute();
			if (overlay) { overlay.addEventListener('click', closeSidebar); }
			document.addEventListener('click', function (event) {
				if (window.innerWidth < 992 && event.target.closest('.header a[href]')) {
					closeSidebar();
				}
			});
		})();
	</script>

</body>

</html>
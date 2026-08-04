(function () {
	'use strict';

	var targetSelector = [
		'footer .footer-top',
		'.mmw-static-page-banner'
	].join(',');

	function ready(fn) {
		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', fn);
			return;
		}
		fn();
	}

	function makeLine(points, material) {
		var geometry = new THREE.BufferGeometry().setFromPoints(points);
		return new THREE.Line(geometry, material);
	}

	function createBackground(section) {
		if (!window.THREE || section.querySelector('.mmw-three-bg')) {
			return;
		}

		if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
			section.classList.add('mmw-three-zone');
			return;
		}

		var isStaticPageBanner = section.classList.contains('mmw-static-page-banner');
		if (window.matchMedia && window.matchMedia('(max-width: 767px)').matches && !isStaticPageBanner) {
			section.classList.add('mmw-three-zone');
			return;
		}

		var width = section.clientWidth;
		var height = section.clientHeight;

		if (width < 120 || height < 120) {
			return;
		}

		section.classList.add('mmw-three-zone');

		var isBanner = section.classList.contains('mmw-home-banner') || section.classList.contains('mmw-inner-banner');

		var holder = document.createElement('div');
		holder.className = 'mmw-three-bg';
		holder.setAttribute('aria-hidden', 'true');
		section.insertBefore(holder, section.firstChild);

		var scene = new THREE.Scene();
		var camera = new THREE.PerspectiveCamera(45, width / height, 0.1, 100);
		camera.position.set(0, 0, 18);

		var renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });
		renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.6));
		renderer.setSize(width, height);
		holder.appendChild(renderer.domElement);

		var group = new THREE.Group();
		scene.add(group);

		var lineMaterial = new THREE.LineBasicMaterial({
			color: isBanner ? 0xf4c600 : 0x173d25,
			transparent: true,
			opacity: isBanner ? 0.42 : 0.34
		});

		var aspect = width / height;
		var gridSize = aspect > 1.4 ? 18 : 13;
		var spacing = width < 640 ? 3.2 : 2.4;
		var grid = new THREE.Group();
		grid.position.z = -5;
		grid.rotation.z = -0.64;

		for (var i = -gridSize; i <= gridSize; i += spacing) {
			grid.add(makeLine([
				new THREE.Vector3(-gridSize, i, 0),
				new THREE.Vector3(gridSize, i, 0)
			], lineMaterial));
			grid.add(makeLine([
				new THREE.Vector3(i, -gridSize, 0),
				new THREE.Vector3(i, gridSize, 0)
			], lineMaterial));
		}

		var nodePositions = [];
		for (var x = -gridSize; x <= gridSize; x += spacing * 2) {
			for (var y = -gridSize; y <= gridSize; y += spacing * 2) {
				nodePositions.push(x, y, 0.02);
			}
		}
		var nodesGeometry = new THREE.BufferGeometry();
		nodesGeometry.setAttribute('position', new THREE.Float32BufferAttribute(nodePositions, 3));
		var nodes = new THREE.Points(nodesGeometry, new THREE.PointsMaterial({
			color: 0xf4c600,
			size: isBanner ? (width < 640 ? 0.1 : 0.13) : (width < 640 ? 0.08 : 0.1),
			transparent: true,
			opacity: isBanner ? 0.9 : 0.72
		}));
		grid.add(nodes);
		group.add(grid);

		if (isBanner) {
			var burst = new THREE.Group();
			var burstMaterial = new THREE.LineBasicMaterial({
				color: 0xf4c600,
				transparent: true,
				opacity: 0.58
			});
			for (var ray = 0; ray < 18; ray += 1) {
				var angle = (Math.PI * 2 / 18) * ray;
				var inner = 1.15;
				var outer = ray % 2 === 0 ? 2.4 : 1.85;
				burst.add(makeLine([
					new THREE.Vector3(Math.cos(angle) * inner, Math.sin(angle) * inner, 0),
					new THREE.Vector3(Math.cos(angle) * outer, Math.sin(angle) * outer, 0)
				], burstMaterial));
			}
			burst.position.set(aspect > 1.4 ? 7.5 : 4.2, 3.2, -3.6);
			burst.rotation.z = 0.4;
			group.add(burst);
		}

		var pointer = { x: 0, y: 0 };
		var smooth = { x: 0, y: 0 };
		var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		var frameId;
		var isTabVisible = true;
		var isMobileDevice = window.matchMedia && window.matchMedia('(max-width: 767px), (hover: none) and (pointer: coarse)').matches;

		if (isMobileDevice) {
			renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.0));
		}

		section.addEventListener('pointermove', function (event) {
			var rect = section.getBoundingClientRect();
			pointer.x = ((event.clientX - rect.left) / rect.width - 0.5) * 2;
			pointer.y = ((event.clientY - rect.top) / rect.height - 0.5) * 2;
		});

		section.addEventListener('pointerleave', function () {
			pointer.x = 0;
			pointer.y = 0;
		});

		document.addEventListener('visibilitychange', function () {
			isTabVisible = !document.hidden;
			if (document.hidden && frameId) {
				window.cancelAnimationFrame(frameId);
				frameId = null;
			} else if (!document.hidden) {
				animate();
			}
		});

		function resize() {
			width = section.clientWidth;
			height = section.clientHeight;
			if (!width || !height) {
				return;
			}
			camera.aspect = width / height;
			camera.updateProjectionMatrix();
			renderer.setSize(width, height);
		}

		var resizeTimer;
		window.addEventListener('resize', function () {
			if (resizeTimer) clearTimeout(resizeTimer);
			resizeTimer = setTimeout(resize, 150);
		});

		function animate() {
			if (!isTabVisible) { return; }
			smooth.x += (pointer.x - smooth.x) * 0.055;
			smooth.y += (pointer.y - smooth.y) * 0.055;

			group.rotation.x = smooth.y * 0.09;
			group.rotation.y = smooth.x * 0.12;
			grid.rotation.z += reducedMotion ? 0 : 0.0008;

			renderer.render(scene, camera);
			frameId = window.requestAnimationFrame(animate);
		}

		var resizeThrottled = function () {
			width = section.clientWidth;
			height = section.clientHeight;
			if (!width || !height) { return; }
			camera.aspect = width / height;
			camera.updateProjectionMatrix();
			renderer.setSize(width, height);
		};
		window.addEventListener('resize', resizeThrottled);
		resizeThrottled();
		animate();

		section.addEventListener('mmw:destroy-three-bg', function () {
			isTabVisible = false;
			if (frameId) { window.cancelAnimationFrame(frameId); frameId = null; }
			window.removeEventListener('resize', resizeThrottled);
			window.removeEventListener('resize', resize);
			if (resizeTimer) clearTimeout(resizeTimer);
			renderer.dispose();
			scene.traverse(function (obj) {
				if (obj.geometry) obj.geometry.dispose();
				if (obj.material) {
					if (Array.isArray(obj.material)) {
						obj.material.forEach(function (m) { m.dispose(); });
					} else {
						obj.material.dispose();
					}
				}
			});
			holder.remove();
		});
	}

	function bindHeroImageMotion() {
		var visuals = document.querySelectorAll('.mmw-split-hero-visual');
		for (var i = 0; i < visuals.length; i += 1) {
			(function (visual) {
				visual.addEventListener('pointermove', function (event) {
					var rect = visual.getBoundingClientRect();
					var x = ((event.clientX - rect.left) / rect.width - 0.5) * 2;
					var y = ((event.clientY - rect.top) / rect.height - 0.5) * 2;
					visual.style.setProperty('--mmw-img-x', (x * 12).toFixed(2) + 'px');
					visual.style.setProperty('--mmw-img-y', (y * -10).toFixed(2) + 'px');
					visual.style.setProperty('--mmw-img-ry', (x * 5).toFixed(2) + 'deg');
					visual.style.setProperty('--mmw-img-rx', (y * -4).toFixed(2) + 'deg');
				});

				visual.addEventListener('pointerleave', function () {
					visual.style.setProperty('--mmw-img-x', '0px');
					visual.style.setProperty('--mmw-img-y', '0px');
					visual.style.setProperty('--mmw-img-ry', '0deg');
					visual.style.setProperty('--mmw-img-rx', '0deg');
				});
			}(visuals[i]));
		}
	}

	ready(function () {
		if (!window.THREE) {
			return;
		}

		var sections = document.querySelectorAll(targetSelector);
		for (var i = 0; i < sections.length; i += 1) {
			createBackground(sections[i]);
		}
		bindHeroImageMotion();
	});
}());

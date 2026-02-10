@props(['modelUrl' => '', 'poster' => '', 'height' => '500px'])

<div class="relative w-full rounded-2xl overflow-hidden glass-panel border border-white/5" style="height: {{ $height }};">
    <!-- Loading State -->
    <div id="loader-{{ $attributes->get('id', 'viewer') }}" class="absolute inset-0 flex items-center justify-center z-10 bg-slate-900/50 backdrop-blur-sm">
        <div class="flex flex-col items-center">
            <div class="w-12 h-12 border-4 border-cyan-500/30 border-t-cyan-500 rounded-full animate-spin mb-4"></div>
            <span class="text-cyan-400 text-sm font-mono tracking-wider">LOADING_MODEL_DATA...</span>
        </div>
    </div>

    <!-- 3D Canvas Container -->
    <div id="canvas-container-{{ $attributes->get('id', 'viewer') }}" class="w-full h-full cursor-move"></div>

    <!-- Controls Overlay -->
    <div class="absolute bottom-4 right-4 flex gap-2 z-20">
        <button onclick="resetCamera_{{ $attributes->get('id', 'viewer') }}()" class="p-2 bg-slate-800/80 hover:bg-cyan-500/20 text-white rounded-lg border border-white/10 transition-colors" title="Reset View">
            <i data-lucide="refresh-cw" class="w-5 h-5"></i>
        </button>
        <button class="p-2 bg-slate-800/80 hover:bg-cyan-500/20 text-white rounded-lg border border-white/10 transition-colors" title="Toggle Wireframe">
            <i data-lucide="box" class="w-5 h-5"></i>
        </button>
    </div>
</div>

<script type="module">
    import * as THREE from 'three';
    import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
    import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';

    const containerId = "canvas-container-{{ $attributes->get('id', 'viewer') }}";
    const loaderId = "loader-{{ $attributes->get('id', 'viewer') }}";
    const modelUrl = "{{ $modelUrl }}";
    
    const container = document.getElementById(containerId);
    if (!container) {
        console.error("Container not found:", containerId);
    } else {
        // Scene Setup
        const scene = new THREE.Scene();
        // Transparent background to show the parent's glass effect or dark bg
        scene.background = null; 

        // Camera
        const camera = new THREE.PerspectiveCamera(45, container.clientWidth / container.clientHeight, 0.1, 1000);
        camera.position.set(0, 1, 3);

        // Renderer
        const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
        renderer.setSize(container.clientWidth, container.clientHeight);
        renderer.setPixelRatio(window.devicePixelRatio);
        container.appendChild(renderer.domElement);

        // Controls
        const controls = new OrbitControls(camera, renderer.domElement);
        controls.enableDamping = true;
        controls.dampingFactor = 0.05;
        controls.minDistance = 1;
        controls.maxDistance = 10;

        // Lights
        const ambientLight = new THREE.AmbientLight(0xffffff, 0.5);
        scene.add(ambientLight);

        const pointLight = new THREE.PointLight(0x06b6d4, 1); // Cyan light
        pointLight.position.set(5, 5, 5);
        scene.add(pointLight);
        
        const pointLight2 = new THREE.PointLight(0x8b5cf6, 1); // Violet light
        pointLight2.position.set(-5, 5, -5);
        scene.add(pointLight2);

        // Load Model
        if (modelUrl) {
            const loader = new GLTFLoader();
            loader.load(
                modelUrl,
                (gltf) => {
                    const model = gltf.scene;
                     // Center the model
                    const box = new THREE.Box3().setFromObject(model);
                    const center = box.getCenter(new THREE.Vector3());
                    model.position.sub(center); // center at origin
                    
                    scene.add(model);
                    
                    // Hide loader
                    document.getElementById(loaderId).style.display = 'none';
                },
                (xhr) => {
                    // console.log((xhr.loaded / xhr.total * 100) + '% loaded');
                },
                (error) => {
                    console.error('An error happened', error);
                    document.getElementById(loaderId).innerHTML = '<span class="text-red-500">Error loading model</span>';
                }
            );
        } else {
             // Fallback geometry if no model provided
            const geometry = new THREE.TorusKnotGeometry(0.6, 0.2, 100, 16);
            const material = new THREE.MeshStandardMaterial({ 
                color: 0x06b6d4, 
                roughness: 0.2,
                metalness: 0.8
            });
            const torus = new THREE.Mesh(geometry, material);
            scene.add(torus);
            document.getElementById(loaderId).style.display = 'none';
        }

        // Animation Loop
        function animate() {
            requestAnimationFrame(animate);
            controls.update();
            renderer.render(scene, camera);
        }
        animate();

        // Handle Resize
        window.addEventListener('resize', () => {
            if(container) {
                camera.aspect = container.clientWidth / container.clientHeight;
                camera.updateProjectionMatrix();
                renderer.setSize(container.clientWidth, container.clientHeight);
            }
        });

        // Expose reset function globally
        window["resetCamera_{{ $attributes->get('id', 'viewer') }}"] = () => {
            camera.position.set(0, 1, 3);
            controls.reset();
        };
    }
</script>

# 3D Model Management Guide - AnatomyX

## Overview
This document provides guidance on managing 3D anatomical models for the AnatomyX platform.

## Directory Structure

```
public/storage/models/
├── skull.glb
├── spine.glb
├── ribs.glb
├── brain.glb
├── spinal-cord.glb
├── heart.glb
├── aorta.glb
├── lungs.glb
├── trachea.glb
├── diaphragm.glb
├── stomach.glb
├── small-intestine.glb
├── liver.glb
├── pancreas.glb
├── biceps.glb
├── triceps.glb
├── kidneys.glb
├── bladder.glb
└── skin.glb
```

## Required Models

Based on the current database seeder, you need the following 3D models:

### Skeletal System
- `skull.glb` - Human skull
- `spine.glb` - Vertebral column
- `ribs.glb` - Rib cage

### Nervous System
- `brain.glb` - Human brain (cerebrum)
- `spinal-cord.glb` - Spinal cord

### Cardiovascular System
- `heart.glb` - Human heart
- `aorta.glb` - Aorta artery

### Respiratory System
- `lungs.glb` - Lungs (pair)
- `trachea.glb` - Trachea/windpipe
- `diaphragm.glb` - Diaphragm muscle

### Digestive System
- `stomach.glb` - Stomach
- `small-intestine.glb` - Small intestine
- `liver.glb` - Liver
- `pancreas.glb` - Pancreas

### Muscular System
- `biceps.glb` - Biceps muscle
- `triceps.glb` - Triceps muscle

### Urinary System
- `kidneys.glb` - Kidneys (pair)
- `bladder.glb` - Urinary bladder

### Integumentary System
- `skin.glb` - Skin cross-section

## Model Specifications

### File Format
- **Primary Format**: GLB (Binary glTF)
- **Alternative**: GLTF with separate bin/texture files
- **Also Supported**: OBJ, FBX (will be converted)

### Technical Requirements
- **Maximum File Size**: 50MB per model (recommended: 5-10MB)
- **Polygons**: 10,000 - 50,000 triangles (optimized for web)
- **Textures**: 2K resolution max (1024x1024 recommended)
- **Compression**: Use Draco compression for smaller file sizes
- **Coordinate System**: Y-up, right-handed

### Quality Guidelines
1. **Anatomically Accurate**: Models should represent realistic human anatomy
2. **Clean Geometry**: No overlapping faces or non-manifold edges
3. **Proper Naming**: Use descriptive names for mesh parts
4. **UV Mapping**: Proper UV unwrapping for textures
5. **Materials**: PBR materials (Base Color, Metallic, Roughness, Normal)

## Free 3D Model Resources

### Recommended Sources

1. **Sketchfab** (https://sketchfab.com)
   - Filter: Free Download, CC Attribution
   - Search: "human anatomy", "medical", specific organ names
   - Download as GLB/GLTF

2. **NIH 3D Print Exchange** (https://3d.nih.gov)
   - Medical-grade anatomical models
   - Public domain
   - Scientific accuracy

3. **Visible Body** (Free Educational Resources)
   - High-quality anatomical models
   - Educational licensing available

4. **TurboSquid** (Free Section)
   - Filter by "Free" and "gltf" or "glb"
   - Check licensing terms

5. **CGTrader** (Free Models)
   - Medical category
   - Free 3D models section

6. **Poly Haven** (https://polyhaven.com)
   - CC0 (Public Domain)
   - High-quality assets

### Creating Custom Models

If you need to create your own models:

1. **Blender** (Free, Open Source)
   - Import anatomical references
   - Model, texture, and export as GLB
   - Use glTF Exporter with Draco compression

2. **ZBrush** (Professional)
   - High-detail sculpting
   - Retopology for web optimization
   - Export to Blender for GLB conversion

## Model Optimization

### Using Blender for Optimization

```bash
# Install Blender (if not installed)
# Then use these Python scripts in Blender

import bpy

# Reduce polygon count
modifier = bpy.context.object.modifiers.new(name="Decimate", type='DECIMATE')
modifier.ratio = 0.5  # Reduce to 50% of original polygons

# Apply modifier
bpy.ops.object.modifier_apply(modifier="Decimate")

# Export as GLB with Draco compression
bpy.ops.export_scene.gltf(
    filepath='output.glb',
    export_format='GLB',
    export_draco_mesh_compression_enable=True,
    export_draco_mesh_compression_level=6
)
```

### Online Optimization Tools

1. **glTF Pipeline** (https://github.com/KhronosGroup/glTF-Pipeline)
   ```bash
   npm install -g gltf-pipeline
   gltf-pipeline -i model.gltf -o model.glb -d
   ```

2. **Draco Compression** (https://github.com/google/draco)
   - Reduces file size by 70-90%
   - Supported by modern browsers

## Uploading Models to AnatomyX

### Via Admin Panel

1. Login as admin (`admin@anatomyx.com`)
2. Navigate to **Admin → Organs**
3. Click **Edit** on the organ
4. Upload 3D model in the "3D Model" file input
5. Save changes

### Direct Upload

1. Copy GLB files to: `public/storage/models/`
2. Ensure file names match the seeder (e.g., `heart.glb`)
3. Set proper permissions: `chmod 644 *.glb`

### Via Command Line

```bash
# Copy models to storage
cp path/to/your/models/*.glb public/storage/models/

# Or use symlink (recommended)
php artisan storage:link
cp path/to/your/models/*.glb storage/app/public/models/
```

## Testing 3D Models

### Model Viewer Testing

Use online tools to verify your models before uploading:

1. **glTF Viewer** (https://gltf-viewer.donmccurdy.com/)
   - Drag and drop GLB files
   - Check lighting, textures, animations

2. **Babylon.js Sandbox** (https://sandbox.babylonjs.com/)
   - Upload and inspect models
   - Performance metrics

3. **Three.js Editor** (https://threejs.org/editor/)
   - Full scene testing
   - Material editing

### In-Platform Testing

After uploading:
1. Go to **3D Atlas → [System] → [Organ]**
2. Verify model loads correctly
3. Check controls (rotate, zoom, pan)
4. Test on mobile devices

## Model Licensing

### Important: Check Licenses!

When using free models, ensure they allow:
- ✅ Commercial use (if applicable)
- ✅ Modification
- ✅ Distribution
- ✅ Educational use

### Recommended License Types
- **CC0** (Public Domain) - Best option
- **CC-BY** (Attribution) - Requires credit
- **Educational/Non-Commercial** - For learning platforms

### Attribution

If using CC-BY or similar licenses, add credits:
1. Create `CREDITS.md` in project root
2. List model name, author, source, and license
3. Display in app footer or about page

## Troubleshooting

### Model Not Displaying
- Check file path in database matches actual file location
- Verify GLB file is not corrupted (test in online viewer)
- Check browser console for errors
- Ensure file size is under 50MB

### Performance Issues
- Use Draco compression
- Reduce polygon count (< 50k triangles)
- Optimize textures (< 2K resolution)
- Use LOD (Level of Detail) for complex models

### Model Appears Black
- Check if model has materials
- Verify normal maps are correct
- Add lighting to the scene
- Check model scale

## Next Steps

1. Download free anatomical models from recommended sources
2. Optimize them for web using Blender or online tools
3. Upload via Admin Panel or direct storage
4. Test in 3D Atlas viewer
5. Add attribution if required by license

For questions or issues, refer to the main documentation or contact the development team.

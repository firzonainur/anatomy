#!/usr/bin/env php
<?php

/**
 * Placeholder GLB Generator
 * Creates simple geometric placeholder GLB files for testing
 * 
 * Note: These are NOT anatomically accurate models.
 * They are simple geometric shapes for testing the 3D viewer.
 * Replace with real anatomical models for production.
 */

$models = [
    'skull' => 'sphere',
    'spine' => 'cylinder',
    'ribs' => 'box',
    'brain' => 'sphere',
    'spinal-cord' => 'cylinder',
    'heart' => 'sphere',
    'aorta' => 'cylinder',
    'lungs' => 'box',
    'trachea' => 'cylinder',
    'diaphragm' => 'box',
    'stomach' => 'sphere',
    'small-intestine' => 'cylinder',
    'liver' => 'box',
    'pancreas' => 'box',
    'biceps' => 'cylinder',
    'triceps' => 'cylinder',
    'kidneys' => 'sphere',
    'bladder' => 'sphere',
    'skin' => 'box',
];

$outputDir = __DIR__ . '/../public/storage/models';

// Ensure directory exists
if (!is_dir($outputDir)) {
    mkdir($outputDir, 0755, true);
}

echo "📦 Generating Placeholder GLB Files...\n\n";
echo "⚠️  WARNING: These are simple geometric placeholders!\n";
echo "   Replace with real anatomical models for production.\n\n";

foreach ($models as $name => $shape) {
    $filename = "$outputDir/$name.glb";
    
    // Generate a minimal GLB file
    $glb = generatePlaceholderGLB($name, $shape);
    file_put_contents($filename, $glb);
    
    $size = filesize($filename);
    echo "✓ Created $name.glb ($shape) - " . number_format($size) . " bytes\n";
}

echo "\n✅ All placeholder models created!\n";
echo "📁 Location: $outputDir\n";
echo "\n📖 Next Steps:\n";
echo "   1. Test the 3D viewer with these placeholders\n";
echo "   2. Download real anatomical models (see 3D_MODEL_GUIDE.md)\n";
echo "   3. Replace placeholders with accurate models\n\n";

/**
 * Generate a minimal GLB file with basic geometry
 */
function generatePlaceholderGLB($name, $shape) {
    // This is a highly simplified GLB generator
    // For production, use proper 3D modeling software
    
    // Minimal glTF 2.0 structure in JSON
    $gltf = [
        'asset' => [
            'version' => '2.0',
            'generator' => 'AnatomyX Placeholder Generator',
        ],
        'scene' => 0,
        'scenes' => [
            [
                'name' => ucfirst($name),
                'nodes' => [0],
            ],
        ],
        'nodes' => [
            [
                'name' => $name,
                'mesh' => 0,
            ],
        ],
        'meshes' => [
            [
                'name' => $name,
                'primitives' => [
                    [
                        'attributes' => [
                            'POSITION' => 0,
                            'NORMAL' => 1,
                        ],
                        'indices' => 2,
                    ],
                ],
            ],
        ],
        'accessors' => getAccessors($shape),
        'bufferViews' => getBufferViews($shape),
        'buffers' => [
            [
                'byteLength' => getBufferLength($shape),
            ],
        ],
    ];
    
    $json = json_encode($gltf, JSON_UNESCAPED_SLASHES);
    $jsonLength = strlen($json);
    $jsonPadding = (4 - ($jsonLength % 4)) % 4;
    $json .= str_repeat(' ', $jsonPadding);
    
    // Create binary buffer with geometry data
    $buffer = getGeometryBuffer($shape);
    $bufferLength = strlen($buffer);
    $bufferPadding = (4 - ($bufferLength % 4)) % 4;
    $buffer .= str_repeat("\0", $bufferPadding);
    
    // GLB header (12 bytes)
    $glb = pack('V', 0x46546C67); // magic: 'glTF'
    $glb .= pack('V', 2); // version: 2
    $totalLength = 12 + 8 + strlen($json) + 8 + strlen($buffer);
    $glb .= pack('V', $totalLength); // length
    
    // JSON chunk
    $glb .= pack('V', strlen($json)); // chunk length
    $glb .= pack('V', 0x4E4F534A); // chunk type: 'JSON'
    $glb .= $json;
    
    // Binary chunk
    $glb .= pack('V', strlen($buffer)); // chunk length
    $glb .= pack('V', 0x004E4942); // chunk type: 'BIN\0'
    $glb .= $buffer;
    
    return $glb;
}

/**
 * Get geometry buffer based on shape type
 */
function getGeometryBuffer($shape) {
    switch ($shape) {
        case 'box':
            return getBoxBuffer();
        case 'sphere':
            return getSphereBuffer();
        case 'cylinder':
            return getCylinderBuffer();
        default:
            return getBoxBuffer();
    }
}

function getBoxBuffer() {
    // Simple box geometry
    $positions = [
        // Front face
        -1.0, -1.0,  1.0,
         1.0, -1.0,  1.0,
         1.0,  1.0,  1.0,
        -1.0,  1.0,  1.0,
        // Back face
        -1.0, -1.0, -1.0,
        -1.0,  1.0, -1.0,
         1.0,  1.0, -1.0,
         1.0, -1.0, -1.0,
    ];
    
    $normals = [
        0, 0, 1,  0, 0, 1,  0, 0, 1,  0, 0, 1,
        0, 0, -1, 0, 0, -1, 0, 0, -1, 0, 0, -1,
    ];
    
    $indices = [
        0, 1, 2,  0, 2, 3,  // front
        4, 5, 6,  4, 6, 7,  // back
    ];
    
    $buffer = '';
    foreach ($positions as $v) $buffer .= pack('f', $v);
    foreach ($normals as $n) $buffer .= pack('f', $n);
    foreach ($indices as $i) $buffer .= pack('v', $i);
    
    return $buffer;
}

function getSphereBuffer() {
    // Simplified octahedron (8 sided shape)
    $positions = [
        0.0,  1.0,  0.0,
        1.0,  0.0,  0.0,
        0.0,  0.0,  1.0,
       -1.0,  0.0,  0.0,
        0.0,  0.0, -1.0,
        0.0, -1.0,  0.0,
    ];
    
    $normals = $positions; // Normalized vertices work as normals for a sphere
    
    $indices = [
        0, 1, 2,  0, 2, 3,  0, 3, 4,  0, 4, 1,
        5, 2, 1,  5, 3, 2,  5, 4, 3,  5, 1, 4,
    ];
    
    $buffer = '';
    foreach ($positions as $v) $buffer .= pack('f', $v);
    foreach ($normals as $n) $buffer .= pack('f', $n);
    foreach ($indices as $i) $buffer .= pack('v', $i);
    
    return $buffer;
}

function getCylinderBuffer() {
    // Simplified cylinder (hexagonal prism)
    $positions = [];
    $normals = [];
    
    // Top circle (6 points)
    for ($i = 0; $i < 6; $i++) {
        $angle = $i * M_PI / 3;
        $positions[] = cos($angle);
        $positions[] = 1.0;
        $positions[] = sin($angle);
        $normals[] = cos($angle);
        $normals[] = 0.0;
        $normals[] = sin($angle);
    }
    
    // Bottom circle (6 points)
    for ($i = 0; $i < 6; $i++) {
        $angle = $i * M_PI / 3;
        $positions[] = cos($angle);
        $positions[] = -1.0;
        $positions[] = sin($angle);
        $normals[] = cos($angle);
        $normals[] = 0.0;
        $normals[] = sin($angle);
    }
    
    $indices = [
        0, 1, 7,  0, 7, 6,
        1, 2, 8,  1, 8, 7,
        2, 3, 9,  2, 9, 8,
    ];
    
    $buffer = '';
    foreach ($positions as $v) $buffer .= pack('f', $v);
    foreach ($normals as $n) $buffer .= pack('f', $n);
    foreach ($indices as $i) $buffer .= pack('v', $i);
    
    return $buffer;
}

function getAccessors($shape) {
    return [
        ['bufferView' => 0, 'componentType' => 5126, 'count' => getVertexCount($shape), 'type' => 'VEC3', 'min' => [-1, -1, -1], 'max' => [1, 1, 1]],
        ['bufferView' => 1, 'componentType' => 5126, 'count' => getVertexCount($shape), 'type' => 'VEC3'],
        ['bufferView' => 2, 'componentType' => 5123, 'count' => getIndexCount($shape), 'type' => 'SCALAR'],
    ];
}

function getBufferViews($shape) {
    $vertexCount = getVertexCount($shape);
    $indexCount = getIndexCount($shape);
    
    return [
        ['buffer' => 0, 'byteOffset' => 0, 'byteLength' => $vertexCount * 12],
        ['buffer' => 0, 'byteOffset' => $vertexCount * 12, 'byteLength' => $vertexCount * 12],
        ['buffer' => 0, 'byteOffset' => $vertexCount * 24, 'byteLength' => $indexCount * 2],
    ];
}

function getBufferLength($shape) {
    return getVertexCount($shape) * 24 + getIndexCount($shape) * 2;
}

function getVertexCount($shape) {
    return match($shape) {
        'box' => 8,
        'sphere' => 6,
        'cylinder' => 12,
        default => 8,
    };
}

function getIndexCount($shape) {
    return match($shape) {
        'box' => 12,
        'sphere' => 24,
        'cylinder' => 18,
        default => 12,
    };
}

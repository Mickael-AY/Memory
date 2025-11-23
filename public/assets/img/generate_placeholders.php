<?php

/**
 * Générateur d'images placeholder pour le jeu Memory God of War
 * Exécutez ce script pour créer des images temporaires
 */

$symbols = [
    'kratos' => 'K',
    'axe' => '⚔',
    'blades' => '🔥',
    'atreus' => 'A',
    'midgard' => 'M',
    'yggdrasil' => '🌳',
    'thor' => '🔨',
    'odin' => 'O',
    'valkyrie' => 'V',
    'draugr' => 'D',
    'jormungandr' => '🐍',
    'fenrir' => '🐺',
    'rune' => 'ᚱ',
    'asgard' => 'Å',
    'mimir' => 'Ḿ',
    'freya' => 'F'
];

$colors = [
    ['bg' => [45, 30, 20], 'text' => [201, 169, 97]],
    ['bg' => [26, 31, 58], 'text' => [201, 169, 97]],
    ['bg' => [60, 40, 25], 'text' => [212, 197, 185]],
    ['bg' => [30, 35, 50], 'text' => [255, 215, 0]],
];

$targetDir = __DIR__;

if (!is_dir($targetDir)) {
    mkdir($targetDir, 0755, true);
}

$count = 0;
foreach ($symbols as $name => $char) {
    $color = $colors[$count % count($colors)];

    // Créer une image 300x300
    $img = imagecreatetruecolor(300, 300);

    // Couleurs
    $bgColor = imagecolorallocate($img, $color['bg'][0], $color['bg'][1], $color['bg'][2]);
    $textColor = imagecolorallocate($img, $color['text'][0], $color['text'][1], $color['text'][2]);
    $borderColor = imagecolorallocate($img, 139, 111, 71);

    // Remplir le fond
    imagefill($img, 0, 0, $bgColor);

    // Ajouter une bordure
    imagerectangle($img, 5, 5, 294, 294, $borderColor);
    imagerectangle($img, 6, 6, 293, 293, $borderColor);

    // Ajouter le texte (symbole)
    $fontSize = 80;
    $fontPath = null;

    // Si on a accès à une police TTF, on l'utilise
    if (file_exists('/Windows/Fonts/arial.ttf')) {
        $fontPath = '/Windows/Fonts/arial.ttf';
    } elseif (file_exists('C:/Windows/Fonts/arial.ttf')) {
        $fontPath = 'C:/Windows/Fonts/arial.ttf';
    }

    if ($fontPath && function_exists('imagettftext')) {
        // Centrer le texte
        $bbox = imagettfbbox($fontSize, 0, $fontPath, $char);
        $x = (300 - ($bbox[2] - $bbox[0])) / 2;
        $y = (300 - ($bbox[7] - $bbox[1])) / 2 + abs($bbox[7]);

        imagettftext($img, $fontSize, 0, $x, $y, $textColor, $fontPath, $char);
    } else {
        // Utiliser la police système
        $x = 100;
        $y = 135;
        imagestring($img, 5, $x, $y, strtoupper($name), $textColor);
    }

    // Ajouter le nom en petit en bas
    $smallFont = 3;
    $textWidth = imagefontwidth($smallFont) * strlen($name);
    $textX = (300 - $textWidth) / 2;
    imagestring($img, $smallFont, $textX, 270, strtoupper($name), $textColor);

    // Sauvegarder
    $filename = $targetDir . '/' . $name . '.png';
    imagepng($img, $filename);
    imagedestroy($img);

    echo "✓ Créé: {$filename}\n";
    $count++;
}

echo "\n✅ {$count} images créées avec succès!\n";
echo "📁 Dossier: {$targetDir}\n";
echo "\n💡 Ces images sont des placeholders temporaires.\n";
echo "   Remplacez-les par de vraies icônes God of War pour un meilleur rendu!\n";

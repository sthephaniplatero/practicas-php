<?php

// Bubble Sort
class NumberSorter {
    public static function bubbleSortDesc(array $numbers): array {
        $n = count($numbers);
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {
                if ($numbers[$j] < $numbers[$j + 1]) {
                    [$numbers[$j], $numbers[$j + 1]] = [$numbers[$j + 1], $numbers[$j]];
                }
            }
        }
        return $numbers;
    }
}

// Merge Sort 
class WordSorter {
    public static function mergeSort(array $words): array {
        if (count($words) <= 1) return $words;

        $mid = intdiv(count($words), 2);
        $left = self::mergeSort(array_slice($words, 0, $mid));
        $right = self::mergeSort(array_slice($words, $mid));

        return self::merge($left, $right);
    }

    private static function merge(array $left, array $right): array {
        $result = [];
        while (!empty($left) && !empty($right)) {
            if (strtolower($left[0]) <= strtolower($right[0])) {
                $result[] = array_shift($left);
            } else {
                $result[] = array_shift($right);
            }
        }
        return array_merge($result, $left, $right);
    }
}

// Insertion Sort 
class NameSorter {
    public static function insertionSort(array $names): array {
        $n = count($names);
        for ($i = 1; $i < $n; $i++) {
            $key = $names[$i];
            $j = $i - 1;
            while ($j >= 0 && strtolower($names[$j]) > strtolower($key)) {
                $names[$j + 1] = $names[$j];
                $j--;
            }
            $names[$j + 1] = $key;
        }
        return $names;
    }
}


$calorias = [450, 320, 560, 210, 400, 150, 500];


$ingredientes = ["Tomate", "Lechuga", "Aguacate", "Pollo", "Zanahoria", "Arroz", "Frijoles"];


$recetas = ["Ensalada César", "Tacos de Pollo", "Smoothie Verde", "Arroz con Frijoles", "Bowl de Quinoa"];

// ORDENAMIENTO
$sortedCalorias = NumberSorter::bubbleSortDesc($calorias);
$sortedIngredientes = WordSorter::mergeSort($ingredientes);
$sortedRecetas = NameSorter::insertionSort($recetas);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>PlanIt! - Ordenamiento de Datos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        h2 { color: #2c3e50; }
        table { border-collapse: collapse; width: 50%; margin-bottom: 30px; background: #fff; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        th { background-color: #3498db; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
    </style>
</head>
<body>

<h1>PlanIt! - Ordenamiento de Datos</h1>

<!-- calorias -->
<h2>Calorías de Recetas</h2>
<table>
    <tr>
        <th>Original</th>
        <th>Orden Descendente</th>
    </tr>
    <?php for ($i = 0; $i < max(count($calorias), count($sortedCalorias)); $i++): ?>
        <tr>
            <td><?php echo $calorias[$i] ?? ''; ?></td>
            <td><?php echo $sortedCalorias[$i] ?? ''; ?></td>
        </tr>
    <?php endfor; ?>
</table>

<!-- ingredientes -->
<h2>Ingredientes</h2>
<table>
    <tr>
        <th>Original</th>
        <th>Orden Alfabético</th>
    </tr>
    <?php for ($i = 0; $i < max(count($ingredientes), count($sortedIngredientes)); $i++): ?>
        <tr>
            <td><?php echo $ingredientes[$i] ?? ''; ?></td>
            <td><?php echo $sortedIngredientes[$i] ?? ''; ?></td>
        </tr>
    <?php endfor; ?>
</table>

<!-- recetas -->
<h2>Recetas</h2>
<table>
    <tr>
        <th>Original</th>
        <th>Orden Alfabético</th>
    </tr>
    <?php for ($i = 0; $i < max(count($recetas), count($sortedRecetas)); $i++): ?>
        <tr>
            <td><?php echo $recetas[$i] ?? ''; ?></td>
            <td><?php echo $sortedRecetas[$i] ?? ''; ?></td>
        </tr>
    <?php endfor; ?>
</table>

</body>
</html>

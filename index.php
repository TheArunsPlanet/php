<?php
// Get all directories in the current path
$basePath = __DIR__;
$items = scandir($basePath);
$directories = [];

foreach ($items as $item) {
    $fullPath = $basePath . DIRECTORY_SEPARATOR . $item;
    if ($item !== '.' && $item !== '..' && is_dir($fullPath)) {
        $directories[] = $item;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects List</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            color: #333;
        }
        h1 {
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }
        .project-list {
            list-style: none;
            padding: 0;
        }
        .project-item {
            background: #f8f9fa;
            margin: 10px 0;
            padding: 15px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .project-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        .project-link {
            text-decoration: none;
            color: #2980b9;
            font-weight: 500;
            display: block;
        }
        .project-link:hover {
            color: #1a5276;
        }
        .no-projects {
            color: #7f8c8d;
            font-style: italic;
        }
    </style>
</head>
<body>
    <h1>Available Projects</h1>
    
    <?php if (!empty($directories)): ?>
        <ul class="project-list">
            <?php foreach ($directories as $dir): ?>
                <li class="project-item">
                    <a href="/<?php echo htmlspecialchars($dir); ?>" class="project-link">
                        <?php echo htmlspecialchars($dir); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p class="no-projects">No project folders found.</p>
    <?php endif; ?>
</body>
</html>
<?php
$caseString = "HOLY ANGEL UNIVERSITY";
$nameString = "Sophia Rain Guevarra";
$sampleString = " PHP String Functions are Powerful! ";
$replaceString = "I love PHP and php is powerful.";
$repeatString = "PHP ";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP String Built-in Functions</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<?php include 'header.php'; ?>

<div class="container">
<h2>Changing the Case of Characters</h2>
<table>
    <tr><th>Function</th><th>Output</th></tr>
    <tr>
        <td>Lowercase</td>
        <td><?= strtolower($caseString); ?></td>
    </tr>
    <tr>
        <td>Uppercase</td>
        <td><?= strtoupper($caseString); ?></td>
    </tr>
    <tr>
        <td>Capitalize</td>
        <td><?= ucwords(strtolower($caseString)); ?></td>
    </tr>
</table>

<h2>Counting Characters and Words</h2>
<table>
    <tr><th>Function</th><th>Output</th></tr>
    <tr>
        <td>Number of Characters</td>
        <td><?= strlen($nameString); ?></td>
    </tr>
    <tr>
        <td>Number of Words</td>
        <td><?= str_word_count($nameString); ?></td>
    </tr>
</table>

<h2>Removing and Replacing Characters</h2>
<table>
    <tr><th>Function</th><th>Output</th></tr>
    <tr>
        <td>Remove whitespaces from left</td>
        <td><?= ltrim($sampleString); ?></td>
    </tr>
    <tr>
        <td>Remove whitespaces from right</td>
        <td><?= rtrim($sampleString); ?></td>
    </tr>
    <tr>
        <td>Remove whitespace from left and right</td>
        <td><?= trim($sampleString); ?></td>
    </tr>
    <tr>
        <td>String replace</td>
        <td><?= str_replace("PHP", "JavaScript", $replaceString); ?></td>
    </tr>
    <tr>
        <td>String ireplace</td>
        <td><?= str_ireplace("php", "Python", $replaceString); ?></td>
    </tr>
    <tr>
        <td>String Repeat</td>
        <td><?= str_repeat($repeatString, 5); ?></td>
    </tr>
</table>

<h2>Other Built-in Functions</h2>
<table>
    <tr><th>Function</th><th>Result</th></tr>
    <tr>
        <td>substr()</td>
        <td><?= substr($caseString, 0, 10); ?></td>
    </tr>
    <tr>
        <td>strpos()</td>
        <td><?= strpos($caseString, "ANGEL"); ?></td>
    </tr>
    <tr>
        <td>strrev()</td>
        <td><?= strrev($caseString); ?></td>
    </tr>
    <tr>
        <td>strcmp()</td>
        <td><?= strcmp("PHP", "php"); ?></td>
    </tr>
    <tr>
        <td>explode()</td>
        <td><?php print_r(explode(" ", $caseString)); ?></td>
    </tr>
    <tr>
        <td>implode()</td>
        <td><?= implode("-", explode(" ", $caseString)); ?></td>
    </tr>
    <tr>
        <td>htmlspecialchars()</td>
        <td><?= htmlspecialchars("<b>PHP</b>"); ?></td>
    </tr>
    <tr>
        <td>addslashes()</td>
        <td><?= addslashes("I'm learning PHP"); ?></td>
    </tr>
    <tr>
        <td>str_shuffle()</td>
        <td><?= str_shuffle("STRING"); ?></td>
    </tr>
</table>
</div>

</body>
</html>
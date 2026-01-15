<!--
Roque, Daryl John Clark Q.
CYB-201
6DWEB
15 January 2025
-->
<!DOCTYPE html>
<html>
    <head>
        <meta charset = 'utf-8'>
        <title>Built-in Functions</title>
        <link href='styles.css' rel='stylesheet'>
    </head>
    <body>
        <header>
            <br>
            <br>
            <h1>BUILT-IN FUNCTIONS</h1>
            <hr>
        </header>
        <?php
        $change = 'Holy Angel University';
        $count = 'DARYL JOHN CLARK ROQUE';
        $rr = 'Our hearts are restless, until they rest in You!';
        $num = 206112.5;
        ?>
        <h2>Changing the Case of Characters</h2>
        <h3>String: <?= $change; ?></h3>
        <table>
            <tr>
                <th>Function</th>
                <th>Output</th>
            </tr>
            <tr>
                <td>Lowercase (strtolower)</td>
                <td class="output"><?= strtolower($change); ?></td>
            </tr>
            <tr>
                <td>Uppercase (strtoupper)</td>
                <td class="output"><?= strtoupper($change); ?></td>
            </tr>
            <tr>
                <td>Capitalize (ucwords)</td>
                <td class="output"><?= ucwords($change); ?></td>
            </tr>
        </table>
        <br>
        <hr>
        <br>
        <h2>Counting Characters and Words</h2>
        <h3>String: <?= $count; ?></h3>
        <table>
            <tr>
                <th>Function</th>
                <th>Output</th>
            </tr>
            <tr>
                <td>Number of Characters (strlen)</td>
                <td class="output"><?= strlen($count); ?></td>
            </tr>
            <tr>
                <td>Number of Words (str_word_count)</td>
                <td class="output"><?= str_word_count($count); ?></td>
            </tr>
        </table>
        <br>
        <hr>
        <br>
        <h2>Removing and Replacing Characters</h2>
        <h3>String: <?= $rr; ?></h3>
        <table>
            <tr>
                <th>Function</th>
                <th>Removes/Replaces/Repeats</th>
                <th>Output</th>
            </tr>
            <tr>
                <td>Remove whitespaces/string from left (ltrim)</td>
                <td>Removes 'Our' from the left</td>
                <td class="output"><?= ltrim($rr, "Our"); ?></td>
            </tr>
            <tr>
                <td>Remove whitespaces/string from right (rtrim)</td>
                <td>Removes 'You!' from the right</td>
                <td class="output"><?= rtrim($rr, "You!"); ?></td>
            </tr>
            <tr>
                <td>Remove whitespace/string from left and right. (trim)</td>
                <td>Removes '!'' from left and right</td>
                <td class="output"><?= trim($rr, "!"); ?></td>
            </tr>
             <tr>
                <td>String replace (str_replace)</td>
                <td>Case sensitive replacement of 'restless' to 'longing'</td>
                <td class="output"><?= str_replace('restless', 'longing', $rr); ?></td>
            </tr>
            <tr>
                <td>String ireplace (str_ireplace)</td>
                <td>Case insensitive replacement of 'YOU' to 'Thee'</td>
                <td class="output"><?= str_ireplace('YOU', 'Thee', $rr); ?></td>
            </tr>
            <tr>
                <td>String repeat (str_repeat)</td>
                <td>Repeats the string 4 times</td>
                <td class="output"><?= str_repeat($rr, 4); ?></td>
            </tr>
        </table>
        <br>
        <hr>
        <br>
        <h2>Working With Numbers</h2>
        <h3>Number: <?= $num; ?></h3>
        <table>
            <tr>
                <th>Function</th>
                <th>Action</th>
                <th>Output</th>
            </tr>
            <tr>
                <td>Rounding halves up (php_round_half_up)</td>
                <td>Rounds halves upwards</td>
                <td class="output"><?= round($num, 1, PHP_ROUND_HALF_UP); ?></td>
            </tr>
            <tr>
                <td>Rounding halves down (php_round_half_down)</td>
                <td>Rounds halves downwards</td>
                <td class="output"><?= round($num, 1, PHP_ROUND_HALF_DOWN); ?></td>
            </tr>
            <tr>
                <td>Rounding halves to even (php_round_half_even)</td>
                <td>Rounds halves to the nearest even number</td>
                <td class="output"><?= round($num, 0, PHP_ROUND_HALF_EVEN); ?></td>
            </tr>
            <tr>
                <td>Rounding halves to odd (php_round_half_odd)</td>
                <td>Rounds halves to the nearest odd number</td>
                <td class="output"><?= round($num, 0, PHP_ROUND_HALF_ODD); ?></td>
            </tr>
            <tr>
                <td>Rounding up to whole number (ceil)</td>
                <td>Rounds a number up to the nearest integer</td>
                <td class="output"><?= ceil($num); ?></td>
            </tr>
             <tr>
                <td>Rounding down to whole number (floor)</td>
                <td>Rounds a number down to the nearest integer</td>
                <td class="output"><?= floor($num); ?></td>
            </tr>
            <tr>
                <td>Square root (sqrt)</td>
                <td>Returns the square root of the number</td>
                <td class="output"><?= sqrt($num); ?></td>
            </tr>
            <tr>
                <td>Exponent power (pow)</td>
                <td>Raises the number to the power of 2</td>
                <td class="output"><?= pow($num, 2); ?></td>
            </tr>
            <tr>
                <td>Number format (number_format)</td>
                <td>Formats number's decimal places (#), point (.), and thousand separator (,)</td>
                <td class="output"><?= number_format($num, 4, '.', ','); ?></td>
            </tr>
            <tr>
                <td>Check number (is_numeric)</td>
                <td>Returns 1 if the value is a number, null if not</td>
                <td class="output"><?= is_numeric($num); ?></td>
            </tr>
</table>
            <br>
        <hr>
        <br>
        <footer> Roque, Daryl John Clark Q. | CYB-201 | &copy;2026</footer>
    </body>
</html>
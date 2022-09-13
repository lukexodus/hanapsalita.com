<?php 
$phrasePure = "Help | How To Use HanapSalita";
include "header.php";
?>

<div class="article-container">
    <div class="article main-content-container">
        <h1>How To Use Our Tools</h1>
        <h2>Search Words By Parts</h2>
        <p>With this tool you can find all words having the same part/s you specified. It could be the beginning of a word, it's end, and/or a portion of the word. You can use more than one filter at the same time as in the examples below:</p>
        <ul>
            <li><b>Start With: pag; End In: o</b> - This will match words like 'paglalaro', 'pagtango', 'pago', etc.</li>
            <li><b>Contain: pag; End In: o</b> - This query will match the same words the previous example matched but it will also match    words in which 'pag' can be found anywhere in the word such as 'mapag-imbento', 'esopago', etc.
                <ul>
                    <li><b>Note: </b>When the 'Contain' filter is used, it doesn't only match words in which the specified part is 'inside' the word, but it will also match words wherein the specified part may be located at the start or end of the word since they are still considered portions of the word.</li>
                </ul>
            </li>
            <li><b>Start With: ma; Contain: u; End In: in</b> - This will match all words that satisfy all of the filters such as 'matulungin', 'matampuhin', 'mairugin', etc.</li>
        </ul>
        <p>You can use this tool without visiting the homepage by writing your query directly in the url as in the examples below:</p>
        <ul>
            <li>hanapsalita.com<wbr>/tagalog_words_that_start_with_kum</li>
            <li>hanapsalita.com<wbr>/tagalog_words_that_contain_lat</li>
            <li>hanapsalita.com<wbr>/tagalog_words_that_end_in_syon</li>
            <li>hanapsalita.com<wbr>/tagalog_words_that_start_with_ad<wbr>_end_in_syon</li>
            <li>hanapsalita.com<wbr>/tagalog_words_that_start_with_ka<wbr>_contain_an</li>
            <li>hanapsalita.com<wbr>/tagalog_words_that_contain_um<wbr>_end_in_ay</li>
            <li>hanapsalita.com<wbr>/tagalog_words_that_start_with_ka<wbr>_contain_o<wbr>_end_in_han</li>
        </ul>
        <p><b>Note: </b>Order is important. Always write '_start_with_' before '_contain_', and always write '_contain_' before '_end_in_'. Otherwise the url will become invalid.</p>

        <p>The site currently only support the Tagalog language. Support for other Philippine languages will be added in the future.</p>

        <h2>Anagram Solver | Unscrambler</h2>
        <p>This tool find words that can be formed from a jumbled or mixed set of letters. It both find words that are the exact matches or close matches of the specified keyword. Exact matches are those that both have the same letters and have the same number of the letters as in the count number of every letter in the specified keyword. Close matches are those that have the same letters but doesn't necessarily have to have the same number of letters as in the count number of the letters in the specified keyword.</p>

        <p>As with the other tools, you can directly use this tool by using the url:<br>hanapsalita.com<wbr>/unscramble_<b>keyword</b><br>This tells the site to unscramble the set of letters specified in the <b>keyword</b>.</p>

        <h2>Crossword Solver | Find Words With Missing Letters</h2>
        <p>This tool allows you to form complex queries using wildcards. You can use two wildcards:
            <ul>
                <li><b>~</b> represents a single unknown character</li>
                <li><b>*</b> represents zero or more unknown characters</li>
            </ul>
            For example,</p>
        <ul>
            <li></li><b>sa~~~an</b> will match words like 'saligan', 'sandaan', 'saanman', etc. Here the matches are exactly 7 letter words since the query only find words that have exactly three characters inside 'sa' and 'an'.</li>
            <li></li><b>sa*an</b> will match all words that start with 'sa' and end in 'an' like 'sabwatan', 'sayawan', 'sangkalibutan', etc. Since * also matches zero characters, the query will also match the word 'saan'.</li>
        </ul>
        <p>You can use the two wildcards at the same time to form more complex queries:</p>
        <ul>
            <li><b>sa~*an</b> This query is similar with sa*an except that it doesn't match the word 'saan' since the query now requires the word to have <strong>at least one character</strong> between 'sa' and 'an'.</li>
            <li><b>sa~a*an</b> This query matches the words 'salaan', 'sanayan', 'sapalaran', etc.</li>
        </ul>
        <p>To use this tool with the url, you can use the syntax:<br>hanapsalita.com<wbr>/find_words<wbr>_with_missing_letters<wbr>_<b>keyword</b></p>
    </div>
</div>

<?php include "footer.php" ?>

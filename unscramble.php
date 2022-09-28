<?php
require_once "model/search_stats_db.php";
require_once "util.php";
require_once "config-variables.php";

if (isset($_GET['query'])) {
    $query = strtolower(cleanWord(trim(filter_input(INPUT_GET, 'query', FILTER_SANITIZE_ADD_SLASHES))));
    $thisUrl = "unscramble_${query}";

    if ($_GET['redirect'] === 'redirect') {
        unset($_GET['redirect']);
        $redirectUrl = "/" . $thisUrl;
        header("Location: ${redirectUrl}");
        die();
    }

    if ($_GET['query'] === '') {
        $inputForgotten = $inputForgottenText;
        $queryInputted = false;
    } else {
        $queryInputted = true;
        $tooManyInputted = strlen($query) > 60;
        if ($tooManyInputted) {
            $tooManyInputtedReminder = $tooManyInputtedReminderText;
        }
    }
}

$queryWrapped = "<span class=\"keyword\">" . $query . "</span>";
$queryUpper = strtoupper($query);
$phraseInLang = ["tagalog"=>"Mga <span class=\"hidden\">Tagalog Na</span> Salitang Nabubuo Mula Sa Mga Letrang ${queryWrapped}", "cebuano"=>"Mga <span class=\"hidden\">Cebuanong</span> Salitang Nabubuo Mula Sa Mga Letrang ${queryWrapped}", "ilocano"=>"Mga <span class=\"hidden\">Ilocanong</span> Salitang Nabubuo Mula Sa Mga Letrang ${queryWrapped}", "hiligaynon"=>"Mga <span class=\"hidden\">Hiligaynon Na</span> Salitang Nabubuo Mula Sa Mga Letrang ${queryWrapped}"];
$phraseEng = "Unscramble ${queryWrapped} | Anagram Solver | Words That Can Be Formed From The Letters ${queryWrapped}";
$phrasePure = "Unscramble ${queryUpper} | Anagram Solver | Words That Can Be Formed From The Letters ${queryUpper}";

$action = "unscramble";
include 'header.php';
require_once 'model/word_db.php';
?>

<div class="content-container">
<aside class="tools">
    <div class="tools-container">
        <div class="tool-container unscrambler">
            <header class="tool-header">
                <h1><span class="tool-title"><?php echo $unscrambleToolTitle; ?></span></h1>
                <h2><?php echo $unscrambleToolSubtitle; ?></h2>
            </header>
            <div class="form-wrapper">
                <form action="unscramble.php" method="get">
                    <input type="submit" value="Unscramble">
                    <input type="text" name="query" placeholder="Enter Letters">
                    <input type="hidden" name="redirect" value="redirect">
                </form>
                <?php if ($inputForgotten) { echo "<small class=\"warning\">" . $inputForgotten . "</small><br>"; } ?>
                <?php if ($tooManyInputtedReminder) { echo "<small class=\"warning\">" . $tooManyInputtedReminder . "</small>"; } ?>
            </div>
        </div>
    </div>
</aside>

<?php
if ($queryInputted) {
    if (!$tooManyInputted) {

        echo "<div class=\"main-content-container\">";
        /*echo "<div class=\"ads in-list\">$ads</div>";*/
        echo "<main><h1>${phraseEng}</h1>";
        echo "<p>Playing Scrabble with friends? Or do you have a homework with jumbled set of letters left for you to solve? Relax and let this tool do all the hard work for you. With HanapSalita.com's Anagram Solver tool, it's never been easier and faster to find all possible words with the combination of the letters you provide!</p><p>Do you want to find some words but only know some portions of it? Try our other tools: <a href='/#search-by-parts' class='underlined'>Search Words By Parts</a> & <a href='/#crossword-solver' class='underlined'>Crossword Solver</a>.</p>";
        echo "<section class=\"word-group-by-language\">";

        $thisUrl = substr($_SERVER['REQUEST_URI'], 1);
        
        $wordsFoundInLanguagesNum = 0;
        foreach ($languagesSupported as $langNum=>$language) {
            [$wordRecords, $wordRecordsNoDuplicates] = WordsDB::unscrambleWord($langNum, $query);
            $wordRecordsNoDuplicates = array_diff($wordRecordsNoDuplicates, $wordRecords);
            $wordRecordsTotal = count($wordRecords);
            $wordRecordsNoDuplicatesTotal = count($wordRecordsNoDuplicates);
            $wordsFound = $wordRecordsTotal != 0 || $wordRecordsNoDuplicatesTotal != 0;
            $wordsTotal = $wordRecordsTotal + $wordRecordsNoDuplicatesTotal;

            if ($wordsFound) {
                ++$wordsFoundInLanguagesNum;
                $phrase = $phraseInLang[$language];
                
                echo "<h2 lang=\"tl\">${phrase}</h2>";
                echo "<p>Found $wordsTotal matching words.</p>";
                echo "<section class=\"exact-matches\">";
                echo "<h3 title=\"Words that have the same letters and of the same number of letters as in the provided keyword.\">Exact Matches</h3>";
                if (count($wordRecords) == 0 ) { echo "<h4>No Exact Matches Found</h4>"; }
                else {
                    echo "<ul class=\"word-list\">";
                    foreach ($wordRecords as $wordRecord) {
                        $word = $wordRecord->word;
                        $verbBaseForm = $wordRecord->verb_base_form;
                        $category = $categories[$wordRecord->category];
                        $classes = ["word-unit"];
                        if (in_array($wordRecord->category, array_keys($categories), true)) { $classes[] = $categoryClassesOptions[$wordRecord->category]; }
                        $classes[] = "exact-letter-num";
                        $classesString = implode(" ", $classes);
                        $wordInfo = "title=\"${category}";
                        if ($category === "Verb Conjugation") {
                            $wordInfo .= " | Base Form: ${verbBaseForm}\"";
                        }
                        elseif ($category === "Verb") {
                            $wordInfo .= " | In Base Form\"";
                        }
                        else { $wordInfo .= "\""; }
                        $wordElement = "<li><span class=\"${classesString}\" ${wordInfo}>${word}</span></li>";
                        echo $wordElement;
                    }
                    echo "</ul>";
                }
                echo "</section>";

                echo "<section class=\"close-matches\">";
                echo "<h3 title=\"Words that have the same letters but doesn't necessarily have to have the same number of the letters as in the provided keyword.\">Close Matches</h3>";
                $lengthStep = -1;
                $firstStepFinished = false;
                $adStep = 0;
                $itemNum = 0;

                if (count($wordRecordsNoDuplicates) == 0 ) { echo "<h4>No Close Matches Found</h4>"; }
                else {
                    foreach ($wordRecordsNoDuplicates as $wordRecordNoDuplicate) {
                        $word = $wordRecordNoDuplicate->word;
                        $length = $wordRecordNoDuplicate->length;
                        $wordLanguage = ucfirst($languagesSupported[$wordRecordNoDuplicate->lang]);
                        $verbBaseForm = $wordRecordNoDuplicate->verb_base_form;
                        $category = $categories[$wordRecordNoDuplicate->category];
                        $classes = ["word-unit"];
                        if (in_array($wordRecordNoDuplicate->category, array_keys($categories), true)) { $classes[] = $categoryClassesOptions[$wordRecordNoDuplicate->category]; }
                        $classes[] = "no-duplicates";
                        $classesString = implode(" ", $classes);
                        $wordInfo = "title=\"${category}";
                        if ($category === "Verb Conjugation") {
                            $wordInfo .= " | Base Form: ${verbBaseForm}\"";
                        }
                        elseif ($category === "Verb") {
                            $wordInfo .= " | In Base Form\"";
                        }
                        else { $wordInfo .= "\""; }
                        $wordElement = "<li lang=\"tl\"><span class=\"${classesString}\" ${wordInfo}>${word}</span></li>";
                        $endTags = $firstStepFinished ? "</ul></section>": "";
                        $wordGroupHeader = "<section class=\"word-group-by-length\"><h4>$length Letter <span class=\"hidden\">${wordLanguage}</span> Words</h4><ul class=\"word-list\">";
    
                        if ($length !== $lengthStep) {
                            ++$adStep;
                            ++$itemNum;
                            echo $endTags;
                            if ((($adStep % $adThreshold) === 0) || ($itemNum >= $itemNumQualifier)) {
                                // echo "<div class=\"ads in-list\">$ads</div>";
                                $itemNum = 0;
                            }
                            echo $wordGroupHeader; echo $wordElement;
                        }
                        else { echo $wordElement; }
    
                        $firstStepFinished = true; 
                        $lengthStep = $length;
                }
                
                } echo "</ul>";
                echo "</section></section>";
                echo "</main></div>";
            }

            else {
                echo <<<_NOTFOUND
                <div class="main-content=container"><main><h2>We did not find any $language words comprising the letters $queryWrapped.</h2></div></main></div>
                _NOTFOUND;
            }

            echo "<div class=\"ads ads1\"><div class='ads1-wrapper'>$ads</div></div>";

            $sublists = getSublists($thisUrl, null, null, null, null, null, null, null);
            if ($sublists) {
                echo "<aside class=\"sublists\"><div class=\"sublists-container\">
                <h3>Related Searches</h3><ul class=\"search-list\">";
                foreach ($sublists as $subsearch) {
                    $search = $subsearch->search;
                    if ($thisUrl === $search) {continue;};
                    $linkTitle = formatTitle($search);
                    echo "<li><a href=\"${search}\">${linkTitle}</a></li>";
                }
                echo "</ul></div></aside>";
            }
            
            echo "<div class='ads2 custom-ad-wrapper'>$customAd</div>";

            $popularSearches = getPopularSearches($popularSearchesLimit);
            if ($popularSearches) {
                echo "<aside class=\"popular-searches\"><div class=\"popular-searches-container\">
                <h3>Popular Searches</h3><ul class=\"search-list\">";
                foreach ($popularSearches as $popularSearch) {
                    $search = $popularSearch->search;
                    if ($thisUrl === $search) {continue;}
                    $linkTitle = formatTitle($search);
                    echo "<li><a href=\"${search}\">${linkTitle}</a></li>";
                }
                echo "</ul></div></aside>";
            }

        } echo "</section>";

        echo <<<_COMMENTS
        <div id="disqus_thread" class="comments"></div>
        <script>
            var disqus_config = function () {
            this.page.url = "$canonical";
            this.page.identifier = "$thisUrl";
            };

            (function() { // DON'T EDIT BELOW THIS LINE
            var d = document, s = d.createElement('script');
            s.src = 'https://hanapsalita.disqus.com/embed.js';
            s.setAttribute('data-timestamp', +new Date());
            (d.head || d.body).appendChild(s);
            })();
        </script>
        <noscript>Please enable JavaScript to view the <a href="https://disqus.com/?ref_noscript">comments powered by Disqus.</a></noscript>
        _COMMENTS;

        $wordsFoundInLanguages = $wordsFoundInLanguagesNum !== 0;
        SearchStatsDB::countVisit($thisUrl, $wordsFoundInLanguages);
    }
}

echo "</div>";
include 'footer.php';

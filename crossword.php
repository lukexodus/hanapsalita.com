<?php
require_once "model/search_stats_db.php";
require_once "util.php";
require_once "config-variables.php";

if (isset($_GET['query'])) {
    $query = strtolower(cleanWordAllowWildcard(trim(filter_input(INPUT_GET, 'query', FILTER_SANITIZE_ADD_SLASHES))));
    $disallowedQueryUsed = !preg_match("/[a-z\-']/", $query) && preg_match("/[~*]/", $query);
    $thisUrl = "find_words_with_missing_letters_${query}";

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
        if ($disallowedQueryUsed) { $disallowedQueryReminder = "You cannot use wildcards only."; }
    }
}

$queryWrapped = "<span class=\"keyword\">" . $query . "</span>";
$queryUpper = strtoupper($query);
$phraseInLang = ["tagalog"=>"Mga <span class=\"hidden\">Tagalog Na</span> Salitang Nabubuo Batay Sa Mga Nawawalang Letra Sa ${queryWrapped}", "cebuano"=>"Mga <span class=\"hidden\">Cebuanong</span> Salitang Nabubuo Batay Sa Mga Nawawalang Letra Sa ${queryWrapped}", "ilocano"=>"Mga <span class=\"hidden\">Ilocanong</span> Salitang Nabubuo Batay Sa Mga Nawawalang Letra Sa ${queryWrapped}", "hiligaynon"=>"Mga <span class=\"hidden\">Hiligaynon Na</span> Salitang Nabubuo Batay Sa Mga Nawawalang Letra Sa ${queryWrapped}"];
$phraseEngH1 = $queryWrapped ? "${queryWrapped} | Crossword Solver | Find Words With Missing Letters" : "Crossword Solver | Find Words With Missing Letters";
$phraseEngGroup = "${length} Letter Words";
$phrasePure = $queryUpper ? "${queryUpper} | Crossword Solver | Find Words With Missing Letters" : "Crossword Solver | Find Words With Missing Letters";

$action = "find-words-with-missing-letters";
include 'header.php';
require_once 'model/word_db.php';
?>

<div class="content-container">
<aside class="tools">
    <div class="tools-container">
        <div class="tool-container crossword-solver">
            <header class="tool-header">
                <h1><span class="tool-title"><?php echo $crosswordToolTitle; ?></span></h1>
                <h2><?php echo $crosswordToolSubtitle; ?></h2>
            </header>
            <div class="form-wrapper">
                <form action="crossword.php" method="get">
                    <input type="submit" value="Find Words">
                    <input type="text" name="query" placeholder="Enter Pattern"><br>
                    <input type="hidden" name="redirect" value="redirect">
                </form>
                <small><?php echo $crosswordSolverInstruction; ?></small>
                <?php if ($inputForgotten) { echo "<small class=\"warning\">" . $inputForgotten . "</small><br>"; } ?>
                <?php if ($tooManyInputtedReminder) { echo "<small class=\"warning\">" . $tooManyInputtedReminder . "</small>"; } ?>
                <?php if ($disallowedQueryReminder) { echo "<small class=\"warning\">" . $disallowedQueryReminder . "</small>"; } ?>
            </div>
        </div>
    </div>
</aside>

<?php
if ($queryInputted) {
    if (!$tooManyInputted && !$disallowedQueryUsed) {

        echo "<div class=\"main-content-container\">";
        /*echo "<div class=\"ads in-list\">$ads</div>";*/
        echo "<main><h1>${phraseEngH1}</h1>";
        echo "<p>Stuck solving a crossword puzzle? No worries! Never lose a word again with HanapSalita.com's Crossword Solver tool. Through this tool you'll be able to find words even with just an incomplete set of letters or you can search for words with similar structures.</p><p>If this tool has helped you, try our other tools: <a href='/#search-by-parts' class='underlined'>Search Words By Parts</a> & <a href='\#unscrambler' class='underlined'>Unscrambler</a></p>";

        $thisUrl = substr($_SERVER['REQUEST_URI'], 1);

        $wordsFoundInLanguagesNum = 0;
        foreach ($languagesSupported as $langNum=>$language) {
            $wordRecords = WordsDB::findMissingLetters($langNum, $query);
            $wordsTotal = count($wordRecords);
            $wordsFound = $wordsTotal != 0;

            if ($wordsFound) {
                ++$wordsFoundInLanguagesNum;
                $phrase = $phraseInLang[$language];

                echo "<section class=\"word-group-by-language\">";
                echo "<h2 lang=\"tl\">${phrase}</h2>";
                echo "<p>Found $wordsTotal matching words</p>";

                $lengthStep = -1;
                $firstStepFinished = false;
                $adStep = 0;
                $itemNum = 0;

                foreach ($wordRecords as $wordRecord) {
                    $word = $wordRecord['word']; $length = $wordRecord['length'];
                    $wordLanguage = ucfirst($languagesSupported[$wordRecord['lang']]);
                    $verbBaseForm = $wordRecord['verb_base_form'];
                    $classes = ["word-unit"];
                    $category = $categories[$wordRecord['category']];
                    if (in_array($wordRecord['category'], array_keys($categories), true)) { $classes[] = $categoryClassesOptions[$wordRecord['category']]; }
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
                    $wordGroupHeader = "<section class=\"word-group-by-length\"><h4>${length} Letter <span class=\"hidden\">${wordLanguage}</span> Words</h4><ul class=\"word-list\">";

                    if ($length !== $lengthStep) {
                        ++$adStep;
                        ++$itemNum;
                        echo $endTags;
                        if ((($adStep % $adThreshold) === 0) || ($itemNum >= $itemNumQualifier)) {
                            /*echo "<div class=\"ads in-list\">$ads</div>";*/
                            $itemNum = 0;
                        }
                        echo $wordGroupHeader; echo $wordElement;
                    }
                    else { echo $wordElement; }

                    $firstStepFinished = true; 
                    $lengthStep = $length;
                } echo "</ul></section></section></main></div>";
            }

            else {
                echo <<<_NOTFOUND
                <div class="main-content=container"><main><h2>We did not find any $language words with missing letters according to the pattern ${queryWrapped}.</h2></div></main></div>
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

        }
        $wordsFoundInLanguages = $wordsFoundInLanguagesNum !== 0;
        SearchStatsDB::countVisit($thisUrl, $wordsFoundInLanguages);
    }
}

echo "</div>";
include 'footer.php'; ?>

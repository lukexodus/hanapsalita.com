<?php
require_once "model/search_stats_db.php";
require_once "model/word_db.php";
require_once "util.php";
require_once "config-variables.php";

if (isset($_GET['start_with']) || isset($_GET['contain']) || isset($_GET['end_in']) ) {
    $language = $_GET['language'];

    $startWithInputted = $_GET['start_with'] !== '';
    $containInputted = $_GET['contain'] !== '';
    $endInInputted = $_GET['end_in'] !== '';

    $thisUrl = "${language}_words_that";
    $startWith = strtolower(cleanWord(trim(filter_input(INPUT_GET, 'start_with', FILTER_SANITIZE_ADD_SLASHES))));
    $contain = strtolower(cleanWord(trim(filter_input(INPUT_GET, 'contain', FILTER_SANITIZE_ADD_SLASHES))));
    $endIn = strtolower(cleanWord(trim(filter_input(INPUT_GET, 'end_in', FILTER_SANITIZE_ADD_SLASHES))));
    if (isset($_GET['redirect'])) {
        if ($startWithInputted) { $thisUrl .= "_start_with_${startWith}"; }
        if ($containInputted) { $thisUrl .= "_contain_${contain}"; }
        if ($endInInputted) { $thisUrl .= "_end_in_${endIn}"; }
    }

     if ($_GET['redirect'] === 'redirect') {
         unset($_GET['redirect']);
         $redirectUrl = "/" . $thisUrl;
         header("Location: ${redirectUrl}");
         die();
     }

    if (!$startWithInputted && !$endInInputted && !$containInputted) {
        $inputForgotten = $inputForgottenText;
        $queryInputted = false;
    } else {
        $queryInputted = true;
        $tooManyStartWithInputted = strlen($startWith) > 60;
        $tooManyContainInputted = strlen($contain) > 60;
        $tooManyEndInInputted = strlen($endIn) > 60;
        $tooManyInputted = $tooManyStartWithInputted || $tooManyContainInputted || $tooManyEndInInputted;
        if ($tooManyInputted) {
            $tooManyInputtedReminder = $tooManyInputtedReminderText;
        }
    }
}

$startWithNotNull = $_GET['start_with'] !== null;
$containNotNull = $_GET['contain'] !== null;
$endInNotNull = $_GET['end_in'] !== null;

$argsNum = 0;
if ($startWithNotNull) { ++$argsNum; }
if ($containNotNull) { ++$argsNum; }
if ($endInNotNull) { ++$argsNum; }

$startWithWrapped = "<span class=\"keyword start-with\">" . $startWith . "</span>";
$containWrapped = "<span class=\"keyword contain\">" . $contain . "</span>";
$endInWrapped = "<span class=\"keyword end-in\">" . $endIn . "</span>";
$startWithUpper = strtoupper($startWith);
$containUpper = strtoupper($contain);
$endInUpper = strtoupper($endIn);
$isSingleQuery = false;
if ($startWith && !$contain && !$endIn) {
    $isSingleQuery = true;
    $singleQuery = $startWith;
    $singleQueryWrapped = $startWithWrapped;
} elseif (!$startWith && $contain && !$endIn) {
    $isSingleQuery = true;
    $singleQuery = $contain;
    $singleQueryWrapped = $containWrapped;
} elseif (!$startWith && !$contain && $endIn) {
    $isSingleQuery = true;
    $singleQuery = $endIn;
    $singleQueryWrapped = $endInWrapped;
}

$wordsInLang = ["tagalog"=>"Mga Salitang", "cebuano"=>"Mga Salitang", "ilocano"=>"Sasao Nga", "hiligaynon"=>"Mga Salitang"];
$startWithInLang = ["tagalog"=>"Nagsisimula Sa", "cebuano"=>"Nagsisimula Sa", "ilocano"=>"Agrugi Ti", "hiligaynon"=>"Nagsisimula Sa"];
$containInLang = ["tagalog"=>"Naglalaman Ng", "cebuano"=>"Naglalaman Ng", "ilocano"=>"Aglaon Ti", "hiligaynon"=>"Naglalaman Ng"];
$andInLang = ["tagalog"=>"At", "cebuano"=>"At", "ilocano"=>"Kin", "hiligaynon"=>"At"];
$endInInLang = ["tagalog"=>"Nagtatapos Sa", "cebuano"=>"Nagtatapos Sa", "ilocano"=>"Agudi Ti", "hiligaynon"=>"Nagtatapos Sa"];

$engWords = "Words That";
$engStartWith = "Start With";
$engContain = "Contain";
$engAnd = "And";
$engEndIn = "End In";

if ($argsNum === 1) {
    if ($startWithNotNull) {
        $phrase = "$wordsInLang[$language] $startWithInLang[$language] ${startWithWrapped}";
        $phrasePure = "$wordsInLang[$language] $startWithInLang[$language] ${startWithUpper}";
        $phraseEng = "${engStartWith} ${startWithWrapped}";
    }
    elseif ($containNotNull) {
        $phrase = "$wordsInLang[$language] $containInLang[$language] ${containWrapped}";
        $phrasePure = "$wordsInLang[$language] $containInLang[$language] ${containUpper}";
        $phraseEng = "${engContain} ${containWrapped}";
    }
    elseif ($endInNotNull) {
        $phrase = "$wordsInLang[$language] $endInInLang[$language] ${endInWrapped}";
        $phrasePure = "$wordsInLang[$language] $endInInLang[$language] ${endInUpper}";
        $phraseEng = "${engEndIn} ${endInWrapped}";;
    }
}
elseif ($argsNum === 2) {
    if ($startWithNotNull && $containNotNull) {
        $phrase = "$wordsInLang[$language] $startWithInLang[$language] ${startWithWrapped} $andInLang[$language] $containInLang[$language] ${containWrapped}";
        $phrasePure = "$wordsInLang[$language] $startWithInLang[$language] ${startWithUpper} $andInLang[$language] $containInLang[$language] ${containUpper}";
        $phraseEng = "${engStartWith} ${startWithWrapped} ${engAnd} ${engContain} ${containWrapped}";
    }
    elseif ($startWithNotNull && $endInNotNull) {
        $phrase = "$wordsInLang[$language] $startWithInLang[$language] ${startWithWrapped} $andInLang[$language] $endInInLang[$language] ${endInWrapped}";
        $phrasePure = "$wordsInLang[$language] $startWithInLang[$language] ${startWithUpper} $andInLang[$language] $endInInLang[$language] ${endInUpper}";
        $phraseEng = "${engStartWith} ${startWithWrapped} ${engAnd} ${engEndIn} ${endInWrapped}";
    }
    elseif ($containNotNull && $endInNotNull) {
        $phrase = "$wordsInLang[$language] $containInLang[$language] ${containWrapped} $andInLang[$language] $endInInLang[$language] ${endInWrapped}";
        $phrasePure = "$wordsInLang[$language] $containInLang[$language] ${containUpper} $andInLang[$language] $endInInLang[$language] ${endInUpper}";
        $phraseEng = "${engContain} ${containWrapped} ${engAnd} ${engEndIn} ${endInWrapped}";
    }
}
elseif ($argsNum === 3) {
    $phrase = "$wordsInLang[$language] $startWithInLang[$language] ${startWithWrapped}, $containInLang[$language] ${containWrapped}, $andInLang[$language] $endInInLang[$language] ${endInWrapped}";
    $phrasePure = "$wordsInLang[$language] $startWithInLang[$language] ${startWithUpper}, $containInLang[$language] ${containUpper}, $andInLang[$language] $endInInLang[$language] ${endInUpper}";
    $phraseEng = "${engStartWith} ${startWithWrapped}, ${engContain} ${containWrapped}, ${engAnd} ${engEndIn} ${endInWrapped}";
}

$phrasePure .= " | Search Words By Parts";

$action = "search-by-parts";
include 'header.php';
?>

<div class="content-container">
<aside class="tools">
    <div class="tools-container">
        <div class="tool-container search-by-parts">
            <header class="tool-header">
                <h1><span class="tool-title"><?php echo $searchToolTitle; ?></span></h1>
            </header>
            <div class="form-wrapper">
                <form action="search.php" method="get">
                    <input type="submit" value="Find">
                    <select name="language"  title="Support for other Philippine languages will be added in the future.">
                        <option value="tagalog">Tagalog</option>
                        <!--<option value="cebuano">Cebuano</option>-->
                        <!--<option value="ilocano">Ilocano</option>-->
                        <!--<option value="hiligaynon">Hiligaynon</option>-->
                    </select>
                    Words That
                    <div class="parts-inputs">
                        <div class="text-field">
                            <input type="text" maxlength="60" name="start_with" id="start_with">
                            <label for="start_with">Start With</label><span>Start With</span>
                        </div>
                        <div class="text-field">
                            <input type="text" maxlength="60" name="contain" id="contain">
                            <label for="contain">Contain</label><span>Contain</span>
                        </div>
                        <div class="text-field">
                            <input type="text" maxlength="60" name="end_in" id="end_in">
                            <label for="end_in">End In</label><span>End In</span>
                        </div>
                    </div>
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
        $wordRecords = WordsDB::getWordsByParts($language, $startWith, $contain, $endIn, $startWithInputted, $containInputted, $endInInputted);
        $wordsTotal = count($wordRecords);
        $wordsFound = $wordsTotal != 0;
        $thisUrl = substr($_SERVER['REQUEST_URI'], 1);
        SearchStatsDB::countVisit($thisUrl, $wordsFound);
        if ($wordsFound) {
            $lengthStep = -1;
            $firstStepFinished = false;
            $adStep = 0;
            $itemNum = 0;

            $phraseEngLowered = strtolower($phraseEng);
            echo "<div class=\"main-content-container\">";
            /*echo "<div class=\"ads in-list\">$ads</div>";*/
            echo "<main><section class=\"main-content\">";
            echo "<h1 lang=\"tl\">${phrase}</h1>";
            $tryUnscramble = $isSingleQuery ? "try <a href='unscramble_$singleQuery' rel='nofollow' class='underlined'>unscrambling $singleQueryWrapped</a> or " : "";
            echo "<p>Found $wordsTotal $language words that ${phraseEngLowered}. Want to find all $language words that rhyme, have the same beginnings, and/or contains specific set of letters? Find them all now with HanapSalita.com's Search Words by Parts tool. With this tool you can now improve your writing, enhance your fluency, and expand your vocabulary in the $language language like never before!</p><p>Not found what you're looking for? You can ${tryUnscramble}check our <a href='/#crossword-solver' class='underlined'>Crossword Solver</a> tool which allows you to form more complex queries.</p>";
            foreach ($wordRecords as $wordRecord) {
                $word = $wordRecord['word']; $length = $wordRecord['length'];
                $language = $wordRecord['lang'];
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
                $wordGroupHeader = "<section class=\"word-group-by-length\"><h3>${length} Letter ${wordLanguage} Words That ${phraseEng}</h3><ul class=\"word-list\">";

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
                else {
                    ++$itemNum;
                    echo $wordElement;
                }

                $firstStepFinished = true; 
                $lengthStep = $length;
            } echo "</ul></section></section>";
            echo "<br><h4>Your writing Partner</h4><p>Writing poems, spoken poetries, or songs doesn't have to be arduous or scary. By using this tool, you can easily discover all words that sound similar such as rhyming words or those that have similar structures. Why tire yourself when you already have a tool that does all the hard work for you? Just type in the keywords, let the tool collect all the words for you, and then the ideas will come to you effortlessly!</p><h4>Your Teaching and Learning Guide</h4><p>Are you a Filipino teacher? Or perhaps you are teaching the Filipino language to someone who could be your child, a student, or a foreigner? Then great! This tool can be of significant help in teaching the Tagalog language to your learners since <a href='https://www.educationcorner.com/improving-your-memory.html'>studies</a> have shown that organization and association of information can improve retention and memorization when learning something. Learning a language is hard and takes a lot of time since you have to input a lot of vocabulary and master verb conjugations. With this tool however, learning the Filipino language can now be more enjoyable since you will be able to find words that are structurally similar which makes them easier to memorize, and discover resembling verb inflections which helps you to remember the verb transformations.</p><h4>For Language Lovers</h4><p>Are you a linguistician or a language enthusiast? Cool! Then you must agree that all languages even those that are in the same family have their own set of peculiarities and distinct characteristics which makes them uniquely interesting. Through this tool you'll be able to discover the certain quirks that make the Filipino language uniquely Filipino. Through studying the Tagalog words' formations and structures using this tool, you'll have a good grasp of the characteristics of the Tagalog language.</p><h4>Have Fuzzy Memory?</h4><p>We all have those times when our memory were fuzzy and forgetful, particularly those times when we're writing and then we forget a particular word and we only remember certain parts of it. Fortunately we can now use this tool so you can find the word you're trying to rememeber. Do you only know the beginning of the word? Its ending? Or a portion of it? Or both? Right on! Just type them in the corresponding input boxes and then let this tool find all the matching words for you. Easy, right?</p><h4>Discover New Words!</h4><p>Whether you're a foreigner learning Tagalog or a Filipino that wishes to improve his Tagalog skills, you'll benefit by using this tool since you will be able to discover new words which expands your vocabulary.</p>";
            echo "</main></div>";

            echo "<div class='ads ads1'><div class='ads1-wrapper'>$ads</div></div>";

            $sublists = getSublists($thisUrl, $argsNum, $startWith, $contain, $endIn, $startWithNotNull, $containNotNull, $endInNotNull);
            if ($sublists) {
                $otherListsTitle = $argsNum === 1 ? "Word Sublists" : "Related Searches";
                echo "<aside class=\"sublists\"><div class=\"sublists-container\">
                <h3>$otherListsTitle</h3><ul class=\"search-list\">";
                foreach ($sublists as $subsearch) {
                    $search = $subsearch->search;
                    if ($thisUrl === $search) {continue;};
                    $linkTitle = formatTitle($search);
                    echo "<li><a href=\"${search}\">${linkTitle}</a></li>";
                }

            echo "</ul></div></aside>"; 
            }
        }

        else {
            $phraseEng = strtolower($phraseEng);
            echo "<div class=\"main-content-container\"><main><h2>We did not find any $language words that $phraseEng</h2><p>Please check the spelling or try another keyword.</p><br></div></main>";
        }

        echo "<div class='ads2 custom-ad-wrapper'>$customAd</div>";

        $popularSearches = getPopularSearches($popularSearchesLimit);
        if ($popularSearches) {
            echo "<aside class=\"popular-searches\"><div class=\"popular-searches-container\">
            <h3>Popular Searches</h3><ul class=\"search-list\">";
            foreach ($popularSearches as $popularSearch) {
                $search = $popularSearch->search;
                if ($thisUrl === $search) {continue;};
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
}

echo "</div>";
include 'footer.php';

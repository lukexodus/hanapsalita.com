<?php
class Word {
    public $word;
    public $lang;
    public $length;
    public $category;
    public $verb_base_form;

    public function __toString() {
        return $this->word;
    }
}
?>
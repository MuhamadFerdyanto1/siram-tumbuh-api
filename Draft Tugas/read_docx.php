<?php
function read_docx($filename){
    $zip = new ZipArchive;
    $content = '';
    if ($zip->open($filename) === TRUE) {
        $xml = $zip->getFromName('word/document.xml');
        $zip->close();
        if ($xml) {
            $dom = new DOMDocument();
            $dom->loadXML($xml);
            $paragraphs = $dom->getElementsByTagNameNS('http://schemas.openxmlformats.org/wordprocessingml/2006/main', 'p');
            foreach ($paragraphs as $p) {
                $texts = $p->getElementsByTagNameNS('http://schemas.openxmlformats.org/wordprocessingml/2006/main', 't');
                foreach ($texts as $t) {
                    $content .= $t->nodeValue;
                }
                $content .= "\n";
            }
        }
    }
    return $content;
}

global $argv;
for ($i = 1; $i < count($argv); $i++) {
    echo "--- " . $argv[$i] . " ---\n";
    echo read_docx($argv[$i]) . "\n\n";
}
?>

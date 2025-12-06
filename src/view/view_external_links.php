<?php

/**
 * Génère la liste des liens externes pour le footer
 */
class ViewExternalLinks
{
    private string $output = "";

    public function __construct() {}

    /**
     * @param array $linksArray Tableau d’objets { page, titre }
     * @return string HTML du bloc de liens
     */
    public function getViewExternalLinks(array $linksArray): string
    {
        $this->output .= "<div class='external-links'>";

        foreach ($linksArray as $item) {
            $page  = htmlspecialchars($item->page);
            $title = htmlspecialchars($item->titre);

            $this->output .= "<a class='external-link' href='{$page}' target='_blank' rel='noopener noreferrer'>{$title}</a>";
        }

        $this->output .= "</div>";

        return $this->output;
    }
}

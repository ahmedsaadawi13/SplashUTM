<?php
// FILE: /app/helpers/PaginatorHelper.php

class PaginatorHelper {
    private $total;
    private $perPage;
    private $currentPage;
    private $totalPages;

    public function __construct($total, $perPage = 20, $currentPage = 1) {
        $this->total = (int)$total;
        $this->perPage = (int)$perPage;
        $this->currentPage = max(1, (int)$currentPage);
        $this->totalPages = ceil($this->total / $this->perPage);
    }

    public function getOffset() {
        return ($this->currentPage - 1) * $this->perPage;
    }

    public function getLimit() {
        return $this->perPage;
    }

    public function getTotalPages() {
        return $this->totalPages;
    }

    public function getCurrentPage() {
        return $this->currentPage;
    }

    public function hasPages() {
        return $this->totalPages > 1;
    }

    public function hasNext() {
        return $this->currentPage < $this->totalPages;
    }

    public function hasPrev() {
        return $this->currentPage > 1;
    }

    public function getNextPage() {
        return $this->hasNext() ? $this->currentPage + 1 : null;
    }

    public function getPrevPage() {
        return $this->hasPrev() ? $this->currentPage - 1 : null;
    }

    public function getPages($range = 5) {
        $pages = array();

        $start = max(1, $this->currentPage - floor($range / 2));
        $end = min($this->totalPages, $start + $range - 1);

        if ($end - $start < $range - 1) {
            $start = max(1, $end - $range + 1);
        }

        for ($i = $start; $i <= $end; $i++) {
            $pages[] = $i;
        }

        return $pages;
    }

    public function render($baseUrl, $queryParam = 'page') {
        if (!$this->hasPages()) {
            return '';
        }

        $html = '<div class="pagination">';

        if ($this->hasPrev()) {
            $prevUrl = $this->buildUrl($baseUrl, $this->getPrevPage(), $queryParam);
            $html .= '<a href="' . htmlspecialchars($prevUrl) . '" class="pagination-prev">&laquo; Previous</a>';
        } else {
            $html .= '<span class="pagination-prev disabled">&laquo; Previous</span>';
        }

        $pages = $this->getPages();

        if ($pages[0] > 1) {
            $url = $this->buildUrl($baseUrl, 1, $queryParam);
            $html .= '<a href="' . htmlspecialchars($url) . '" class="pagination-page">1</a>';

            if ($pages[0] > 2) {
                $html .= '<span class="pagination-ellipsis">...</span>';
            }
        }

        foreach ($pages as $page) {
            $url = $this->buildUrl($baseUrl, $page, $queryParam);

            if ($page == $this->currentPage) {
                $html .= '<span class="pagination-page active">' . $page . '</span>';
            } else {
                $html .= '<a href="' . htmlspecialchars($url) . '" class="pagination-page">' . $page . '</a>';
            }
        }

        if ($pages[count($pages) - 1] < $this->totalPages) {
            if ($pages[count($pages) - 1] < $this->totalPages - 1) {
                $html .= '<span class="pagination-ellipsis">...</span>';
            }

            $url = $this->buildUrl($baseUrl, $this->totalPages, $queryParam);
            $html .= '<a href="' . htmlspecialchars($url) . '" class="pagination-page">' . $this->totalPages . '</a>';
        }

        if ($this->hasNext()) {
            $nextUrl = $this->buildUrl($baseUrl, $this->getNextPage(), $queryParam);
            $html .= '<a href="' . htmlspecialchars($nextUrl) . '" class="pagination-next">Next &raquo;</a>';
        } else {
            $html .= '<span class="pagination-next disabled">Next &raquo;</span>';
        }

        $html .= '</div>';

        return $html;
    }

    private function buildUrl($baseUrl, $page, $queryParam) {
        $separator = strpos($baseUrl, '?') !== false ? '&' : '?';
        return $baseUrl . $separator . $queryParam . '=' . $page;
    }
}

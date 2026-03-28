// assets/js/lecteur.js
// Script JS séparé pour la page lecteur.php

document.addEventListener('DOMContentLoaded', function() {
    // Configuration PDFReader
    const pdfData = window.pdfReaderConfig;
    if (pdfData) {
        window.pdfReader = new PDFReader(pdfData);
    }
});

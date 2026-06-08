
function callTEEditor(teid){
    tinymce.init({
        selector: teid, 
        statusbar: false,
        paste_data_images: true,
        plugins: "paste",
        paste_retain_style_properties: "all",
        paste_webkit_styles: "all",
        paste_merge_formats: false, 
        relative_urls: false,
        convert_urls: false,
        remove_script_host: false,  
       menubar: false,
        plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template table charmap hr pagebreak nonbreaking anchor insertdatetime advlist lists wordcount textpattern noneditable  charmap  emoticons',
         
        toolbar: 'bold italic underline | fontsizeselect formatselect | alignleft aligncenter alignright alignjustify |   numlist bullist | forecolor backcolor |  charmap  insertfile image  link ',
        toolbar_sticky: true,
        toolbar_items_size: 'small',
        browser_spellcheck: true,
        imagetools_proxy: 'proxy.php',
        imagetools_toolbar: "rotateleft rotateright | flipv fliph | editimage imageoptions",
        valid_elements: '*[*]',
        extended_valid_elements: "p[style]",
    
    });
}
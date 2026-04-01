tinymce.init({
    selector: 'textarea#default',
    license_key: 'gpl',
    width: 1000,
    heigth: 300,
    Plugins:[
                'advlist', 'autolink', 'link', 'image', 'lists', 'charmap', 'preview', 'anchor', 'pagebreak',
                'searchreplace', 'wordcount', 'visualblocks', 'code', 'fullscreen', 'insertdatetime', 'media',
                'table', 'emoticons', 'template', 'codesample'
    ],
    toolbar: 'undo redo | styles | bold italic underline | alignleft aligncenter alignright alignjustify |' + 'bullist numlist outdent indent | link image | print preview media fullscreen |' + 
    'forecolor dackcolor emoticons',
    menu: {
        favs: { title: 'menu' , items: 'emoticons | visualaid code | searchplace'}, 
    }
})
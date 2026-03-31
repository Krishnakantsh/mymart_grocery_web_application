function autoEditor() {
    document.querySelectorAll(".editor").forEach((el) => {
        ClassicEditor.create(el).catch((error) => {
            console.error(error);
        });
    });
}


autoEditor(); 

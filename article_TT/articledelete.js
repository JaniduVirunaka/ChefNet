// articledelete.js

function deleteArticle(article_id) {
    if (confirm("Are you sure you want to delete this article?")) {
        // Send an AJAX request to delete the article
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                // Display the response message
                alert(this.responseText);
                // Remove the article from the DOM
                var articleElement = document.getElementById("article_" + article_id);
                if (articleElement) {
                    articleElement.remove();
                }
            }
        };
        xhttp.open("GET", "delete_article.php?id=" + article_id, true);
        xhttp.send();
    }
}

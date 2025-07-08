function deleteNews(news_id) {
    if (confirm("Are you sure you want to delete this news article?")) {
        // Send an AJAX request to delete the news article
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                // Display the response message
                alert(this.responseText);
                // Remove the news article from the DOM
                var newsElement = document.getElementById("news_" + news_id);
                if (newsElement) {
                    newsElement.remove();
                }
            }
        };
        xhttp.open("GET", "delete_news.php?id=" + news_id, true);
        xhttp.send();
    }
}
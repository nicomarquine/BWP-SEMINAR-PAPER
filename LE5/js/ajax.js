function ajaxRequest(page, callback) {
    const xhr = new XMLHttpRequest();
    xhr.open('GET', 'ajaxData/' + page + '.php');

    xhr.onload = () => {
        if (xhr.readyState === XMLHttpRequest.DONE) {
            if ((xhr.status >= 200 && xhr.status < 300) || xhr.status === 304) {
                let functionName = window[callback];
                if (typeof functionName === 'function') {
                    functionName(xhr.responseText);
                } else {
                    alert('Unsupported AJAX callback method ' + callback + '()');
                }
            } else {
                alert('AJAX error: ' + xhr.statusText);
            }
        }
    };

    xhr.send();
}

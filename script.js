function getParam(name){
    const url = new URL(window.location.href);
    return url.searchParams.get(name);
    }
    
    document.getElementById("utm_source").value = getParam("utm_source");
    document.getElementById("utm_medium").value = getParam("utm_medium");
    document.getElementById("utm_campaign").value = getParam("utm_campaign");
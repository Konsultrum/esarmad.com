class com.oop.loaders.ContentLoader
{
    function ContentLoader()
    {
    } // End of the function
    function load(file, place, bar, info)
    {
        bar._loaded = false;
        place._loaded = false;
        place._parent._loaded = false;
        place.mcl = new MovieClipLoader();
        place.mcl_Listener = new Object();
        place.mcl_Listener.onLoadProgress = function (target, bytesLoaded, bytesTotal)
        {
            if (bar != undefined)
            {
                bar.loading._xscale = bytesLoaded / bytesTotal * 100;
            } // end if
            info.htmlText = "<bytes>" + bytesLoaded + "bytes</bytes>";
        };
        place.mcl.addListener(place.mcl_Listener);
        place.mcl.loadClip(file, place);
        place.mcl_Listener.onLoadInit = function ()
        {
            place._loaded = true;
            bar._loaded = true;
            place._parent._loaded = true;
        };
    } // End of the function
} // End of Class

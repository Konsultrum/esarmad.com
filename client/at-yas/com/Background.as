class com.Background extends com.oop.loaders.ContentLoader
{
    var time, pattern, _holder, bg, bg_isImage, bgOwner, _mask, bgDefault, bgDefault_isImage, load;
    function Background()
    {
        super();
        time = 500;
        pattern = new com.oop.data.Pattern();
        _holder = _root.createEmptyMovieClip("bg", 1);
    } // End of the function
    function setTime(n)
    {
        time = n;
    } // End of the function
    function addPattern(file, bar, w, h)
    {
        bg = _holder.attachMovie("slider_holder", "bg" + _holder.getNextHighestDepth(), _holder.getNextHighestDepth());
        bg._alpha = 0;
        bg_isImage = false;
        pattern.load(file || fileDefault, bg, w || Stage.width, h || Stage.height, bar);
        bg._holder.mcl_Listener.bgOwner = this;
        bg._holder.mcl_Listener.onLoadComplete = function ()
        {
            bgOwner.seePattern();
        };
    } // End of the function
    function seePattern()
    {
        this.setMask();
        bg._visible = true;
        bg._alpha = 100;
        new com.oop.core.Watcher(_mask, "end", true, this, "remove");
        bgDefault = bg;
        bgDefault_isImage = bg_isImage;
    } // End of the function
    function remove(clip)
    {
        pattern.remove(clip);
        clip.removeMovieClip();
    } // End of the function
    function resize(w, h)
    {
        if (bg_isImage)
        {
            this.center(bg);
        }
        else
        {
            pattern.resize(bg, w || Stage.width, h || Stage.height);
        } // end else if
        if (bg != bgDefault)
        {
            if (bgDefault_isImage)
            {
                this.center(bgDefault);
            }
            else
            {
                pattern.resize(bgDefault, w || Stage.width, h || Stage.height);
            } // end if
        } // end else if
        _mask._width = Stage.width;
        _mask._height = Stage.height;
    } // End of the function
    function addImage(file, bar)
    {
        bg = _holder.createEmptyMovieClip("bg" + _holder.getNextHighestDepth(), _holder.getNextHighestDepth());
        bg._alpha = 0;
        bg_isImage = true;
        this.load(file || fileDefault, bg, bar);
        new com.oop.core.Watcher(_holder, "_loaded", true, this, "seeImage");
    } // End of the function
    function setMask()
    {
        _mask = _root.attachMovie("mask_bg", "mask_bg", 2);
        _mask._width = Stage.width;
        _mask._height = Stage.height;
        bg.setMask(_mask);
    } // End of the function
    function seeImage()
    {
        this.setMask();
        _holder.unwatch("_loaded");
        this.center(bg);
        bg._alpha = 100;
        new com.oop.core.Watcher(_mask, "end", true, this, "remove");
        bgDefault = bg;
        bgDefault_isImage = bg_isImage;
    } // End of the function
    function center(clip)
    {
        clip._x = (Stage.width - clip._width) / 2;
        clip._y = (Stage.height - clip._height) / 2;
    } // End of the function
    var fileDefault = "img/pattern_default.gif";
} // End of Class

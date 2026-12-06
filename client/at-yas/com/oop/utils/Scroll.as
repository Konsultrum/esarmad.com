class com.oop.utils.Scroll
{
    var bar, view, mask, animator, hScroll, yScroll, _parent, _height, startDrag, stopDrag, owner;
    function Scroll(b, v, m)
    {
        bar = b;
        view = v;
        mask = m;
        animator = new com.oop.animation.Animator();
    } // End of the function
    function init()
    {
        hScroll = view._height;
        yScroll = bar.slider._y = 0;
        animator = new com.oop.animation.Animator();
        bar.slider._visible = true;
        bar.slider._y = 0;
        bar.owner = this;
        bar.onEnterFrame = _onEnterFrame;
        bar.slider.onPress = function ()
        {
            this.startDrag(false, -1, 0, -1, _parent.bg._height - _height);
        };
        bar.slider.onMouseUp = function ()
        {
            this.stopDrag();
        };
        bar.bg.onPress = function ()
        {
            var _loc2 = _parent.slider;
            _loc2._y = _parent._ymouse - _loc2._width;
        };
    } // End of the function
    function _onEnterFrame()
    {
        with (this.owner)
        {
            if (hScroll != view._height)
            {
                testScrollView();
            } // end if
            if (yScroll != bar.slider._y)
            {
                scrollView();
            } // end if
        } // End of with
    } // End of the function
    function stop()
    {
        delete bar.onEnterFrame;
        bar.slider._visible = false;
        bar.slider._y = 0;
    } // End of the function
    function scrollView()
    {
        var _loc2 = bar.slider._y * (view._height - mask._height) / (bar.bg._height - bar.slider._height);
        animator.tween(view, "_y", view._y, mask._y - _loc2, 500, "Quad", "easeOut");
        yScroll = bar.slider._y;
    } // End of the function
    function testScrollView()
    {
        if (mask._height < view._height)
        {
            bar.slider._y = 0;
            view._y = mask._y;
            bar.slider._visible = true;
            bar.slider._height = bar._height / 5;
            bar.bg.enabled = true;
            hScroll = view._height;
        }
        else
        {
            bar.slider._visible = false;
            bar.bg.enabled = false;
            bar.slider._y = 0;
        } // end else if
    } // End of the function
} // End of Class

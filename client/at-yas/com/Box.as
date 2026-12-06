class com.Box extends MovieClip
{
    var shadowDelay, shadowBox, myself, animator, colorT, blurT, shadowT, delayF, loader, mask, view, bar, scroll, shadow, bg, _visible, close_btn, owner, gotoAndStop, _x, _y, xDefault, yDefault, _width, wDefault, _height, hDefault, _xscale, _yscale, intShadow, _parent, clickOn, _name, enabled, _holder, _loader, _message, clear;
    function Box()
    {
        super();
        shadowDelay = 0;
        shadowBox = 0;
        myself = this;
        animator = new com.oop.animation.Animator();
        colorT = new com.oop.animation.transitions.ColorTransition();
        blurT = new com.oop.animation.transitions.BlurTransition();
        shadowT = new com.oop.animation.transitions.ShadowTransition();
        delayF = 1 + animator.defaultIntervalTime / 100;
        loader = new com.oop.loaders.ContentLoader();
        this.defaultPropertys();
        blurT.addFormat("view", {blurX: 15, blurY: 15, quality: 3});
        blurT.addFormat("rollOver", {blurX: 7, blurY: 7, quality: 3});
        colorT.addFormat("white", {ra: 1, rb: 255, ga: 1, gb: 255, ba: 1, bb: 255, aa: 1, ab: 0});
        scroll = new com.oop.utils.Scroll(bar, view, mask);
    } // End of the function
    function setShadow(n)
    {
        if (n > 0)
        {
            shadowBox = n;
            shadowT.removeFormat("sh10");
            shadowT.addFormat("sh10", {distance: 0, angle: 0, blurX: shadowBox, blurY: shadowBox, strength: 1});
        } // end if
    } // End of the function
    function defaultPropertys()
    {
        view._x = mask._x = _left;
        view._y = mask._y = _top;
        bar.slider._visible = false;
        shadow._visible = false;
        bar._visible = false;
        bg._visible = false;
        _visible = false;
        view._visible = false;
        close_btn._visible = false;
        view._alpha = 0;
        this.setPositions(Stage.width / 2, Stage.height / 2, true, true);
        this.setMargins(10, 10, 10, 10);
        this.setSize(0, 0);
    } // End of the function
    function center(prop, val)
    {
        if (prop == "_x")
        {
            return (Number(val - (view._width + _left + _right) / 2));
        }
        else if (prop == "_y")
        {
            return (Number(val - (view._height + _top + _bottom) / 2));
        }
        else
        {
            return (val);
        } // end else if
    } // End of the function
    function setBar(val)
    {
        bar._visible = val;
    } // End of the function
    function setBg(val)
    {
        bg._visible = val;
    } // End of the function
    function setCloseButton(val, path, funct, sound)
    {
        close_btn._visible = val;
        close_btn.owner = this;
        close_btn.onPress = function ()
        {
            path[funct]();
        };
        close_btn.onRollOver = function ()
        {
            owner.playSnd(sound);
            this.gotoAndStop("over");
        };
        close_btn.onRollOut = function ()
        {
            this.gotoAndStop("out");
        };
    } // End of the function
    function setMargins(t, l, b, r)
    {
        if (t != undefined)
        {
            _top = t;
        } // end if
        if (l != undefined)
        {
            _left = l;
        } // end if
        if (r != undefined)
        {
            _right = r;
        } // end if
        if (b != undefined)
        {
            _bottom = b;
        } // end if
        view._x = l;
        view._y = t;
        mask._x = l;
        mask._y = t;
        mask._width = bg._width - _left - _right;
        mask._height = bg._height - _top - _bottom;
    } // End of the function
    function setPositions(x, y, cx, cy)
    {
        if (cx)
        {
            x = this.center("_x", x);
        } // end if
        if (cy)
        {
            y = this.center("_y", y);
        } // end if
        _x = x;
        _y = y;
    } // End of the function
    function setDefault(x, y, w, h)
    {
        xDefault = x ? (x) : (_x);
        yDefault = y ? (y) : (_y);
        wDefault = w ? (w) : (_width);
        hDefault = h ? (h) : (_height);
    } // End of the function
    function setScale(s)
    {
        _xscale = s;
        _yscale = s;
    } // End of the function
    function setSize(w, h)
    {
        if (w == undefined)
        {
            w = view._width + _left + _right;
        } // end if
        if (h == undefined)
        {
            h = view._height + _top + _bottom;
        } // end if
        bar.bg._height = h;
        bg._height = h;
        mask._height = h - (_bottom + _top);
        bg._width = w;
        mask._width = w - (_right + _left);
        close_btn._x = w - close_btn._width;
        shadow._height = bg._height;
        mask._x = _left;
        mask._y = _top;
        if (bg._visible)
        {
            shadow._visible = true;
        } // end if
        this.controlShadow(100);
    } // End of the function
    function controlShadow(delay)
    {
        if (bg._visible && shadowBox > 0)
        {
            if (delay > shadowDelay)
            {
                _global.clearTimeout(intShadow);
                shadowT.stopTweenClip(bg);
                shadowT.remove(bg);
                _global.clearTimeout(intShadow);
                shadowDelay = delay + 100;
                intShadow = _global.setTimeout(this, "addShadow", shadowDelay * delayF);
            } // end if
        } // end if
    } // End of the function
    function addShadow()
    {
        shadowT.applyF(bg, "_default", "sh10");
        shadowT.init(bg);
        shadowT.end(bg, "Quad", "easeOut", 500);
        shadowDelay = 0;
    } // End of the function
    function resizeW(delay, time, _class, _function, val, center)
    {
        this.controlShadow(delay + time);
        if (val == undefined)
        {
            val = view._width + _left + _right;
        } // end if
        _global.clearTimeout(mask.int_width);
        _global.clearTimeout(bg.int_width);
        _global.clearTimeout(close_btn.int_x);
        mask.int_width = _global.setTimeout(this, "tween", delay * delayF, mask, "_width", val - _right - _left, time, _class, _function);
        bg.int_width = _global.setTimeout(this, "tween", delay * delayF, bg, "_width", val, time, _class, _function);
        close_btn.int_x = _global.setTimeout(this, "tween", delay * delayF, close_btn, "_x", val - close_btn._width, time, _class, _function);
    } // End of the function
    function resizeH(delay, time, _class, _function, val, center)
    {
        this.controlShadow(delay + time);
        if (val == undefined)
        {
            val = view._height + _top + _bottom;
        } // end if
        _global.clearTimeout(mask.int_height);
        _global.clearTimeout(bg.int_height);
        _global.clearTimeout(bar.bg.int_height);
        mask.int_height = _global.setTimeout(this, "tween", delay * delayF, mask, "_height", val - _bottom - _top, time, _class, _function);
        bg.int_height = _global.setTimeout(this, "tween", delay * delayF, bg, "_height", val, time, _class, _function);
        bar.bg.int_height = _global.setTimeout(this, "tween", delay * delayF, bar.bg, "_height", val, time, _class, _function);
    } // End of the function
    function moveX(delay, time, _class, _function, val, center)
    {
        if (val == undefined)
        {
            val = xDefault;
        } // end if
        this.tweenBox(delay, "_x", val, time, _class, _function, center);
    } // End of the function
    function moveY(delay, time, _class, _function, val, center)
    {
        if (val == undefined)
        {
            val = yDefault;
        } // end if
        this.tweenBox(delay, "_y", val, time, _class, _function, center);
    } // End of the function
    function fade(delay, time, _class, _function, val)
    {
        this.tweenBox(delay, "_alpha", val, time, _class, _function);
    } // End of the function
    function scale(delay, time, _class, _function, val)
    {
        this.tweenBox(delay, "_xscale", val, time, _class, _function);
        this.tweenBox(delay, "_yscale", val, time, _class, _function);
    } // End of the function
    function blurOut(delay, time, _class, _function, format)
    {
        view._visible = true;
        _global.setTimeout(blurT, "applyF", delay * delayF, view, "_default", format || "rollOver");
        if (!view.filters[0])
        {
            _global.setTimeout(blurT, "init", delay * delayF, view);
        } // end if
        _global.setTimeout(blurT, "end", delay * delayF, view, _class, _function, time);
    } // End of the function
    function blurIn(delay, time, _class, _function, format)
    {
        view._visible = true;
        _global.setTimeout(blurT, "applyF", delay * delayF, view, format || "rollOver");
        if (!view.filters[0])
        {
            _global.setTimeout(blurT, "init", delay * delayF, view);
        } // end if
        _global.setTimeout(blurT, "start", delay * delayF, view, _class, _function, time);
    } // End of the function
    function transOut(delay, time, _class, _function)
    {
        view._visible = true;
        this.blurOut(delay * delayF, time, _class, _function, "view");
        this.tweenView(delay * delayF, "_alpha", 0, time, _class, _function);
        _global.setTimeout(this, "clean", (time + delay) * delayF);
        _global.setTimeout(blurT, "remove", (time + delay) * delayF, view);
    } // End of the function
    function transIn(delay, time, _class, _function)
    {
        view._visible = true;
        this.blurIn(delay * delayF, time, _class, _function, "view");
        this.tweenView(delay * delayF, "_alpha", 100, time, _class, _function);
        _global.setTimeout(blurT, "remove", (time + delay) * delayF, view);
    } // End of the function
    function colorOut(delay, time, _class, _function, clip, format)
    {
        clip = clip || this;
        clip._visible = true;
        _global.setTimeout(colorT, "applyF", delay, clip, "_default", format || "white");
        _global.setTimeout(colorT, "end", delay * delayF, clip, _class, _function, time);
    } // End of the function
    function colorIn(delay, time, _class, _function, clip, format)
    {
        clip = clip || this;
        clip._visible = true;
        _global.setTimeout(colorT, "applyF", delay, clip, format || "white");
        _global.setTimeout(colorT, "start", delay * delayF, clip, _class, _function, time);
    } // End of the function
    function maskIn(delay, time, _class, _function)
    {
        _global.clearTimeout(mask.int_y);
        _global.clearTimeout(mask.int_height);
        this.tweenMask(delay, "_height", bg._height, time, _class, _function, 0);
        this.tweenMask(delay, "_y", _top, time, _class, _function, bg._height / 2);
    } // End of the function
    function maskOut(delay, time, _class, _function)
    {
        this.tweenMask(delay, "_height", 0, time, _class, _function);
        this.tweenMask(delay, "_y", bg._height / 2, time, _class, _function);
    } // End of the function
    function tween(clip, prop, val, time, _class, _function, center)
    {
        _visible = true;
        if (center)
        {
            val = this.center(prop, val);
        } // end if
        animator.tween(clip, prop, clip[prop], val, time, _class, _function);
    } // End of the function
    function tweenBox(delay, prop, val, time, _class, _function, center)
    {
        _global.clearTimeout(this["int" + prop]);
        set("int" + prop, _global.setTimeout(this, "tween", delay * delayF, this, prop, val, time, _class, _function, center));
    } // End of the function
    function tweenView(delay, prop, val, time, _class, _function)
    {
        _global.clearTimeout(view["int" + prop]);
        view["int" + prop] = _global.setTimeout(this, "tween", delay * delayF, view, prop, val, time, _class, _function);
    } // End of the function
    function tweenMask(delay, prop, val, time, _class, _function, initVal)
    {
        _global.clearTimeout(mask["int" + prop]);
        if (initVal == undefined)
        {
            initVal = mask[prop];
        } // end if
        mask["int" + prop] = _global.setTimeout(animator, "tween", delay * delayF, mask, prop, initVal, val, time, _class, _function);
    } // End of the function
    function addClickOn()
    {
        var _loc2 = _parent;
        if (!clickOn)
        {
            clickOn = _loc2.attachMovie("clickon1_mc", "clickOn_" + _name, _loc2.getNextHighestDepth());
            clickOn.xEnd = _x + (_width - clickOn._width) / 2;
            clickOn.yEnd = _y + _height;
            clickOn.xStart = clickOn._x = _x + _width / 2;
            clickOn.yStart = clickOn._y = _y + _height / 2;
            clickOn._xscale = clickOn._yscale = 0;
        } // end if
        this.tween(clickOn, "_xscale", 100, 1000, "Elastic", "easeOut");
        this.tween(clickOn, "_yscale", 100, 1000, "Elastic", "easeOut");
        this.tween(clickOn, "_x", clickOn.xEnd, 2000, "Elastic", "easeOut");
        this.tween(clickOn, "_y", clickOn.yEnd, 2000, "Elastic", "easeOut");
    } // End of the function
    function removeClickOn()
    {
        this.tween(clickOn, "_xscale", 0, 200, "Quad", "easeIn");
        this.tween(clickOn, "_yscale", 0, 200, "Quad", "easeIn");
        this.tween(clickOn, "_x", clickOn.xStart, 1000, "Elastic", "easeOut");
        this.tween(clickOn, "_y", clickOn.yStart, 1000, "Elastic", "easeOut");
    } // End of the function
    function clickOnOut()
    {
        this.frost(clickOn);
        clickOn.removeMovieClip();
    } // End of the function
    function addRibette()
    {
        var _loc2 = _parent;
        if (!clickOn)
        {
            clickOn = _loc2.attachMovie("clickon2_mc", "clickOn_" + _name, _loc2.getNextHighestDepth());
            clickOn._alpha = 0;
        } // end if
        clickOn._x = _x + (_width - clickOn._width);
        clickOn._y = _y + _height - clickOn._height;
        clickOn._visible = true;
        this.tween(clickOn, "_alpha", 100, 200, "Quad", "easeIn");
    } // End of the function
    function removeRibette()
    {
        this.tween(clickOn, "_alpha", 0, 200, "Quad", "easeIn");
        _global.setTimeOut(this, "visible", 200 * delayF, clickOn, false);
    } // End of the function
    function visible(clip, n)
    {
        clip._visible = n || false;
    } // End of the function
    function _enabled(clip, n)
    {
        clip.enabled = n || false;
    } // End of the function
    function load(file, msg, css)
    {
        enabled = false;
        this.addLoader(msg, css);
        _holder = view.createEmptyMovieClip("_holder", 1);
        _holder._alpha = 0;
        loader.load(file, _holder, _loader.bar);
    } // End of the function
    function addLoader(msg, css)
    {
        _loader = view.createEmptyMovieClip("loader", 0);
        _message = _loader.attachMovie("title_txt", "message", 1);
        var _loc2 = _loader.attachMovie("loader_mc", "bar", 2);
        _message._x = -3.500000E+000;
        _message.write.autoSize = "left";
        if (css)
        {
            _message.write.styleSheet = css;
        } // end if
        _message.write.htmlText = msg;
        _loc2._y = _message._height;
        _loc2._width = _message.write._width - 3.500000E+000;
        if (mask._width > _loader._width)
        {
            _loader._x = (mask._width - _loader._width) / 2;
        } // end if
        if (mask._height > _loader._height)
        {
            _loader._y = (mask._height - _loader._height) / 2;
        } // end if
        return (_loader);
    } // End of the function
    function playSnd(n)
    {
        var _loc2 = new Sound();
        _loc2.onSoundComplete = function ()
        {
            this.clear();
            this = null;
            false;
        };
        _loc2.loadSound(n, true);
    } // End of the function
    function setScroll(n)
    {
        if (n)
        {
            scroll.init();
        }
        else
        {
            scroll.stop();
        } // end else if
    } // End of the function
    function frost(clip)
    {
        if (clip)
        {
            colorT.stopTweenClip(clip);
            blurT.stopTweenClip(clip);
            shadowT.stopTweenClip(clip);
            animator.stopTweenClip(clip);
        }
        else
        {
            colorT.stopAllTweens(this);
            blurT.stopAllTweens(this);
            shadowT.stopAllTweens(this);
            animator.stopAllTweens(this);
            colorT.stopTweenClip(clickOn);
            blurT.stopTweenClip(clickOn);
            animator.stopTweenClip(clickOn);
            clickOn.removeMovieClip();
        } // end else if
    } // End of the function
    function clean()
    {
        blurT.remove(view);
        colorT.remove(view);
        for (var _loc2 in view)
        {
            if (view[_loc2] instanceof MovieClip)
            {
                this.frost(view[_loc2]);
                view[_loc2].removeMovieClip();
            } // end if
        } // end of for...in
    } // End of the function
    function onUnload()
    {
        shadowT.remove(bg);
        this.frost();
        this.clean();
    } // End of the function
    var _top = 10;
    var _left = 10;
    var _right = 10;
    var _bottom = 10;
} // End of Class

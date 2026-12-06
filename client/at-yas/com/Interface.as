class com.Interface
{
    var plus, r, config, configFile, css, margin, shadowBoxDefault, soundL, soundTL, soundBL, music, slideOnMouse, bgTypeDefault, bgImageDefault, bg, loader, bgListener, owner, mainBox, nodeSelected, timeLineW, bgPatternPos, topBox, topMenu, bottomBox, titleBox, musicList, musicBox, mode, slideShow_btn, menuBox, mouseListener, timeLine, topLinks, intMoveBG, intMoveTL, timeLinePos, blurOut, playSnd, addRibette, blurIn, removeRibette, enabled, intTC, intAM, thumbMenu, gotoAndStop, slideShow, write, title, _parent, link, directionS, main, intSetBG, intSS, intSI, intSB, addClickOn, removeClickOn, musicPlayer;
    function Interface(root, xmlFile, marginTL, sound1, sound2, sound3)
    {
        plus = 0;
        r = root;
        config = new com.oop.data.XmlDatum();
        configFile = xmlFile;
        css = new TextField.StyleSheet();
        css.load("styles/main.css");
        margin = marginTL || 10;
        shadowBoxDefault = 0;
        soundL = sound1;
        soundTL = sound2;
        soundBL = sound3;
        music = new com.oop.data.Music();
        slideOnMouse = true;
        Stage.align = "TL";
        Stage.scaleMode = "noScale";
        this.createTopBox();
        this.createBottomBox();
        this.createMainBox();
    } // End of the function
    function loadBgDefault()
    {
        bgTypeDefault = config.bgType;
        bgImageDefault = config.bgImg;
        bg = new com.Background();
        if (bgTypeDefault == "image")
        {
            bg.addImage(bgImageDefault, loader.bar);
        }
        else
        {
            bg.addPattern(bgImageDefault, loader.bar);
        } // end else if
        bgListener = new Object();
        bgListener.owner = this;
        bgListener.onResize = function ()
        {
            owner.resizeSite();
        };
        Stage.addListener(bgListener);
        var _loc2 = "<t_part1>LOADING</t_part1> <t_part2>BACKGROUND</t_part2>";
        loader = mainBox.addLoader(_loc2, css);
        new com.oop.core.Watcher(loader.bar, "_loaded", true, this, "init");
        mainBox.moveX(0, 1000, "Elastic", "easeOut", Stage.width / 2, true);
        mainBox.resizeW(0, 500, "Circ", "easeOut");
    } // End of the function
    function init()
    {
        mainBox.moveX(0, 300, "Quad", "easeOut", 0, false);
        mainBox.resizeW(0, 300, "Quad", "easeOut", Stage.width);
        mainBox.tween(loader, "_x", (Stage.width - loader._width) / 2, 300, "Quad", "easeOut");
        _global.setTimeout(mainBox, "setBar", 300, false);
        mainBox.transOut(0, 300, "Quad", "easeOut");
        _global.setTimeout(this, "addTimeLine", 1120);
        mainBox.resizeH(0, 300, "Quad", "easeOut", 30);
        mainBox.setDefault(undefined, undefined, undefined, 30);
        this.createMusicBox();
        this.createTitleBox();
        this.createMenuBox();
    } // End of the function
    function setBg()
    {
        var _loc3 = nodeSelected.nodeName == "image" ? (nodeSelected.parentNode.parentNode) : (nodeSelected.parentNode);
        var _loc5 = _loc3.attributes.bgColor;
        var _loc6 = _loc3.attributes.bgAlpha;
        var _loc2 = _loc3.attributes.bgImg;
        var _loc4 = _loc3.attributes.bgType;
        if (_loc2 != bgImageDefault && _loc2 != undefined)
        {
            if (_loc4 == "image")
            {
                bg.addImage(_loc2);
                bg.bg._x = 0;
                bg.bg._y = 0;
            }
            else
            {
                bg.addPattern(_loc2, undefined, timeLineW);
                bg.bg._x = bgPatternPos;
            } // end if
        } // end else if
        if (_loc4 != undefined)
        {
            bgTypeDefault = _loc4;
        } // end if
        if (_loc2 != undefined)
        {
            bgImageDefault = _loc2;
        } // end if
    } // End of the function
    function resizeSite()
    {
        bg.resize(bg.bg._width);
        topBox.setSize(Stage.width, topBox.hDefault);
        topMenu.write._width = topBox.mask._width;
        topBox.view.next._x = topBox.mask._width - topBox.view.next._width;
        bottomBox.setSize(Stage.width, bottomBox.hDefault);
        bottomBox.view.next._x = bottomBox.mask._width - bottomBox.view.next._width;
        bottomBox._y = Stage.height - bottomBox.hDefault;
        if (config.align == "left")
        {
            titleBox._x = 0;
        }
        else if (config.align == "center")
        {
            titleBox._x = (Stage.width - titleBox._width) / 2;
        }
        else
        {
            titleBox._x = Stage.width - titleBox._width;
        } // end else if
        titleBox.setDefault();
        titleBox.clickOn.removeMovieClip();
        titleBox.clickOn = undefined;
        musicList._yscale = 0;
        var _loc8 = Stage.width - (musicBox.wDefault + 10);
        var _loc7 = Stage.height - (musicBox.hDefault + 10 + (bottomBox.hDefault || 0));
        musicBox.setDefault(_loc8, _loc7, musicBox.wDefault, musicBox.hDefault);
        musicBox.moveX(0, 40, "Quad", "easeOut");
        musicBox.moveY(0, 40, "Quad", "easeOut");
        musicBox.resizeH(0, 40, "Quad", "easeOut", musicBox.hDefault);
        musicList._yscale = 100;
        if (mode == "viewer")
        {
            mainBox._loader.bar.unwatch("_loaded");
            mainBox.clean();
            mainBox.colorT.remove();
            mainBox.blurT.remove();
            mainBox.frost(mainBox.view);
            this.clearTimeouts();
            var _loc9 = nodeSelected.nodeName == "image" ? (1.100000E+000) : (1.300000E+000);
            var _loc6 = nodeSelected.nodeName == "image" ? (1.100000E+000) : (1.500000E+000);
            var _loc3 = Stage.height / _loc9;
            _loc7 = (Stage.height - _loc3) / 2;
            var _loc4 = Stage.width - musicBox.bg._width;
            var _loc5 = _loc4 / _loc6;
            _loc8 = (_loc4 - _loc5) / 2;
            slideShow_btn.removeMovieClip();
            mainBox.moveX(0, 40, "Quad", "easeOut", _loc8);
            mainBox.moveY(0, 40, "Quad", "easeOut", _loc7);
            mainBox.resizeW(0, 40, "Quad", "easeOut", _loc5);
            mainBox.resizeH(0, 40, "Quad", "easeOut", _loc3);
            menuBox.moveX(0, 40, "Quad", "easeOut", musicBox.xDefault);
            menuBox.moveY(0, 40, "Quad", "easeOut", titleBox.hDefault + 50);
            _loc3 = Stage.height - 110 - titleBox.hDefault - musicBox.hDefault;
            if (_loc3 > 300)
            {
                _loc3 = 300;
            } // end if
            if (_loc3 < 50)
            {
                _loc3 = 50;
            } // end if
            menuBox.resizeH(0, 40, "Quad", "easeOut", _loc3);
            menuBox.setDefault(musicBox.xDefault, titleBox.hDefault + 50, undefined, _loc3);
            _global.setTimeout(this, "tweenContent", 140);
            _global.setTimeout(this, "addMenu", 140);
        }
        else
        {
            menuBox.moveX(0, 40, "Quad", "easeOut", Stage.width + 5);
            menuBox.moveY(0, 40, "Quad", "easeOut", titleBox.hDefault + 50);
            mainBox.moveX(0, 40, "Quad", "easeOut", 0);
            mainBox.moveY(0, 40, "Quad", "easeOut", (Stage.height - mainBox.bg._height) / 2);
            mainBox.bg._width = Stage.width;
            mainBox.mask._width = Stage.width;
        } // end else if
    } // End of the function
    function mouseControl()
    {
        mouseListener = new Object();
        mouseListener.musicBox = musicBox;
        mouseListener.mainBox = mainBox;
        mouseListener.menuBox = menuBox;
        mouseListener.bottomBox = bottomBox;
        mouseListener.timeLine = timeLine;
        mouseListener.owner = this;
        mouseListener.slideOnMouse = slideOnMouse;
        mouseListener.onMouseMove = function ()
        {
			
            var _loc2 = musicBox;
            if (_loc2._xmouse > 0 && _loc2._xmouse < _loc2.bg._width && _loc2._ymouse > 0 && _loc2._ymouse < _loc2.bg._height)
            {
                var _loc6 = _loc2.view._height + 30;
                var _loc3 = Stage.height - (_loc2._height + 10 + (bottomBox.hDefault || 0));
                var _loc5 = menuBox._y + menuBox._height + 10;
                var _loc4 = menuBox._height - (_loc5 - _loc3);
                if (_loc4 < 50)
                {
                    _loc4 = 50;
                } // end if
                if (Math.floor(_loc2._y) != Math.floor(_loc3))
                {
                    _loc2.moveY(0, 500, "Quad", "easeOut", _loc3);
                } // end if
                if (Math.floor(_loc2.bg._height) != Math.floor(_loc6))
                {
                    _loc2.resizeH(0, 500, "Quad", "easeOut", _loc6);
                } // end if
                if (_loc3 < _loc5 && Math.floor(menuBox.bg._height) != Math.floor(_loc4) && menuBox._visible == true)
                {
                    menuBox.resizeH(0, 500, "Quad", "easeOut", _loc4);
                } // end if
                if (owner.mode == "timeline" && slideOnMouse == true && owner.timeLine.mode != "transit")
                {
                    owner.slide(false);
                    slideOnMouse = false;
                } // end if
            }
            else
            {
                if (Math.floor(_loc2._y) != Math.floor(_loc2.yDefault))
                {
                    _loc2.moveY(0, 500, "Quad", "easeOut", _loc2.yDefault);
                } // end if
                if (Math.floor(_loc2.bg._height) != Math.floor(_loc2.hDefault))
                {
                    _loc2.resizeH(0, 500, "Quad", "easeOut", _loc2.hDefault);
                } // end if
                if (Math.floor(menuBox.bg._height) != Math.floor(menuBox.hDefault) && menuBox._visible == true)
                {
                    menuBox.resizeH(0, 500, "Quad", "easeOut", menuBox.hDefault);
                } // end if
                if (owner.mode == "timeline" && slideOnMouse == false && owner.timeLine.mode != "transit")
                {
                    owner.slide(true);
                    slideOnMouse = true;
                } // end if
            } // end else if
        };
        Mouse.addListener(mouseListener);
    } // End of the function
    function setTimeLinePropertys()
    {
        mainBox.frost();
        mainBox.clean();
        mainBox.setSize(Stage.width, mainBox.hDefault);
        mainBox.mask._width = Stage.width;
        mainBox.mask._height = Stage.height;
        mainBox.mask._x = 0;
        mainBox.mask._y = -Stage.height / 2;
        mainBox.view._x = 0;
        mainBox.view._y = mainBox.bg._height / 2;
    } // End of the function
    function addTimeLine(xpos)
    {
        var _loc13 = 0;
        topLinks = new Array();
        mainBox.playSnd(soundBL);
        this.setTimeLinePropertys();
        var _loc8 = 0;
        var _loc12 = 3.500000E+000;
        var _loc15 = plus++;
        timeLine = mainBox.view.attachMovie("slider_holder", "timeLine", 1);
        var _loc4 = timeLine.attachMovie("title_txt", "title0", 0);
        this.addMessage(_loc4, "<titleTL>" + config.title + "</titleTL>");
        _loc4._y = _loc4._y - _loc4._height / 2;
        var _loc9 = config.items;
        for (var _loc7 = 0; _loc7 < _loc9.length - 1; ++_loc7)
        {
            this.addStick("separation", margin);
            var _loc14 = ++_loc13 < 10 ? ("0" + _loc13 + ". ") : (_loc13 + ". ");
            _loc8 = timeLine._width + margin;
            _loc4 = timeLine.attachMovie("title_txt", "title" + timeLine.getNextHighestDepth(), timeLine.getNextHighestDepth());
            this.addMessage(_loc4, "<menuTL>" + _loc14 + _loc9[_loc7].attributes.title.toUpperCase() + "</menuTL>");
            _loc4._x = _loc8 - _loc12;
            _loc4._y = _loc4._y - _loc4._height / 2;
            topLinks.push({n: _loc9[_loc7], x: _loc4._x});
            _loc8 = _loc4._width + _loc4._x + margin;
            var _loc5 = _loc9[_loc7].childNodes;
            for (var _loc2 = 0; _loc2 < _loc5.length; ++_loc2)
            {
                if (_loc9[_loc7].nodeName == "portfolio")
                {
                    this.addStick("large", margin);
                    this.addStick("short", margin);
                    this.addStick("large", margin);
                    _loc8 = timeLine._width + margin;
                    _loc4 = timeLine.attachMovie("title_txt", "title" + timeLine.getNextHighestDepth(), timeLine.getNextHighestDepth());
                    this.addMessage(_loc4, "<submenuTL>" + _loc5[_loc2].attributes.title.toUpperCase() + "</submenuTL>");
                    _loc4._x = _loc8 - _loc12;
                    _loc4._y = _loc4._y - _loc4._height / 1.700000E+000;
                    topLinks.push({n: _loc5[_loc2], x: _loc4._x});
                    var _loc6 = _loc5[_loc2].childNodes;
                    for (var _loc3 = 0; _loc3 < _loc6.length; ++_loc3)
                    {
                        this.addStick("large", margin);
                        this.addStick("short", margin);
                        this.stickControl(this.addStick("active", margin), _loc6[_loc3]);
                        this.addStick("short", margin);
                        this.addStick("large", margin);
                        this.addStick("short", margin);
                        this.addStick("large", margin);
                        this.addStick("short", margin);
                        this.addStick("large", margin);
                    } // end of for
                    continue;
                } // end if
                this.addStick("large", margin);
                this.addStick("short", margin);
                this.stickControl(this.addStick("active", margin), _loc5[_loc2]);
                this.addStick("short", margin);
                this.addStick("large", margin);
                this.addStick("short", margin);
                this.addStick("large", margin);
                this.addStick("short", margin);
                this.addStick("large", margin);
            } // end of for
        } // end of for
        this.addStick("large", margin);
        this.addStick("short", margin);
        this.addStick("large", margin);
        this.addStick("short", margin);
        this.addStick("large", margin);
        this.addStick("short", margin);
        this.addStick("large", margin);
        this.addStick("short", margin);
        this.addStick("large", margin);
        this.addStick("short", margin);
        this.addStick("large", margin);
        this.addStick("short", margin);
        this.addStick("large", margin);
        this.writeTopMenu();
        this.slide(true, xpos);
        mainBox.view._alpha = 0;
        mainBox.tweenView(0, "_alpha", 100, 500, "Quad", "easeOut");
        this.mouseControl();
        mode = "timeline";
    } // End of the function
    function writeTopMenu()
    {
        var _loc4 = "<p class=\'top\' align=\'center\'>";
        var _loc3;
        var _loc6;
        var _loc7;
        var _loc5 = "top";
        for (var _loc2 = 0; _loc2 < topLinks.length; ++_loc2)
        {
            _loc6 = topLinks[_loc2].x;
            _loc7 = topLinks[_loc2].n.nodeName == "gallery" ? (true) : (false);
            if (_loc2 != 0)
            {
                if (_loc7)
                {
                    _loc4 = _loc4 + "   ";
                    _loc5 = "topG";
                }
                else
                {
                    _loc4 = _loc4 + "   -   ";
                    _loc5 = "top";
                } // end if
            } // end else if
            _loc3 = "<a class=\'" + _loc5 + "\' href=\'asfunction:_root.main.moveTo," + _loc6 + "\'>";
            _loc3 = _loc3 + topLinks[_loc2].n.attributes.title;
            _loc3 = _loc3 + "</a>";
            _loc4 = _loc4 + _loc3;
        } // end of for
        _loc4 = _loc4 + "</p>";
        topMenu.write.htmlText = _loc4;
    } // End of the function
    function writeTopMenuDisabled()
    {
        var _loc4 = "<p class=\'top\' align=\'center\'>";
        var _loc3;
        var _loc7;
        var _loc6;
        var _loc5 = "top";
        for (var _loc2 = 0; _loc2 < topLinks.length; ++_loc2)
        {
            _loc7 = topLinks[_loc2].x;
            _loc6 = topLinks[_loc2].n.nodeName == "gallery" ? (true) : (false);
            if (_loc2 != 0)
            {
                if (_loc6)
                {
                    _loc4 = _loc4 + "   ";
                    _loc5 = "topG";
                }
                else
                {
                    _loc4 = _loc4 + "   -   ";
                    _loc5 = "top";
                } // end if
            } // end else if
            _loc3 = "<a class=\'" + _loc5 + "\'>";
            _loc3 = _loc3 + topLinks[_loc2].n.attributes.title;
            _loc3 = _loc3 + "</a>";
            _loc4 = _loc4 + _loc3;
        } // end of for
        _loc4 = _loc4 + "</p>";
        topMenu.write.htmlText = _loc4;
    } // End of the function
    function moveTo(xS)
    {
        if (mode == "timeline")
        {
            bg.bg.moveTo(Number(xS));
            //timeLine.moveTo(Number(xS));
			//timeLine.moveTo(xS,0);
			
			timeLine._x = -xS;
        }
        else
        {
            this.timeLineMode(Number(xS));
        } // end else if
    } // End of the function
	
    function slide(n, xpos)
    {
        _global.clearTimeout(intMoveBG);
        _global.clearTimeout(intMoveTL);
        if (n == undefined)
        {
            n = true;
        } // end if
        if (n)
        {
            timeLineW = timeLine._width != undefined && timeLine._width > Stage.width ? (timeLine._width) : (Stage.width);
            bg.resize(timeLineW);
            if (bgTypeDefault == "pattern")
            {
                bg.bg._x = bgPatternPos;
                bg.bg.init(8.000000E-002);
                if (xpos)
                {
                    intMoveBG = _global.setTimeout(bg.bg, "moveTo", 700, Number(xpos));
                } // end if
            } // end if
            timeLine._x = timeLinePos;
            timeLine.init(9.000000E-002);
            if (xpos)
            {
                intMoveTL = _global.setTimeout(timeLine, "moveTo", 700, Number(xpos));
            } // end if
        }
        else
        {
            bg.bg.stop();
            timeLine.stop();
            timeLinePos = timeLine._x;
            bgPatternPos = bgTypeDefault == "pattern" ? (bg.bg._x) : (timeLinePos);
        } // end else if
    } // End of the function
    function addStick(_type, margin)
    {
        var _loc3 = timeLine._width + margin;
        var _loc2 = timeLine.attachMovie("stick_mc", "stick" + timeLine.getNextHighestDepth(), timeLine.getNextHighestDepth());
        _loc2.gotoAndStop(_type);
        _loc2._x = _loc3;
        _loc2._y = _loc2._y - _loc2._height / 2;
        return (_loc2);
    } // End of the function
    function stickControl(stick, node)
    {
        var _loc3 = stick.control;
        _loc3.title = node.attributes.title;
        _loc3.node = node;
        _loc3.maxH = Stage.height / 2 - 100;
        _loc3.minH = 100;
        _loc3.dH = _loc3._height;
        _loc3.intOnScreenTest = _global.setTimeout(this, "onScreenTest", 700 + Math.random() * 3000, _loc3);
    } // End of the function
    function onScreenTest(clip)
    {
        if (clip.screenTest == undefined)
        {
            clip.screenTest = setInterval(this, "offScreenTest", 200, clip);
        } // end if
        var _loc4 = timeLine._x + clip._parent._x;
        if (_loc4 > 0 && _loc4 < Stage.width)
        {
            clearInterval(clip.screenTest);
            var _loc5 = Math.floor(Math.random() * 2);
            clip.direction = _loc5 == 0 ? (-1) : (1);
            if (clip.direction == -1)
            {
                clip._rotation = -180;
                clip._y = clip.dH;
                clip._x = clip._width;
                clip._height = clip.dH;
            }
            else
            {
                clip._x = 0;
                clip._y = 0;
                clip._height = clip.dH;
                clip._rotation = 0;
            } // end else if
            clip.h = clip.minH + Math.random() * (clip.maxH - clip.minH);
            mainBox.tween(clip, "_height", clip.h, 500, "Quad", "easeOut");
            clip.intBox = _global.setTimeout(this, "addBoxOnStick", 700, clip);
            clip.screenTest = setInterval(this, "offScreenTest", 200, clip);
        } // end if
    } // End of the function
    function offScreenTest(clip)
    {
        var _loc4 = timeLine._x + clip._parent._x;
        if (_loc4 < -clip._parent._width || _loc4 > Stage.width + clip._parent._width)
        {
            clearInterval(clip.screenTest);
            _global.clearTimeout(clip.intBox);
            mainBox.frost(clip);
            clip._parent.box.removeMovieClip();
            clip._height = clip.dH;
            clip.screenTest = setInterval(this, "onScreenTest", 200, clip);
        } // end if
    } // End of the function
    function addBoxOnStick(clip)
    {
        clip._parent.box.removeMovieClip();
        var _loc2 = clip._parent.attachMovie("box_mc", "box", 100);
        _loc2.setShadow(shadowBoxDefault);
        _loc2.owner = this;
        switch (clip.node.nodeName)
        {
            case "image":
            {
                _loc2.setMargins(10, 10, 10, 8);
                var _loc3 = "thumbs/" + clip.node.attributes.img;
                _loc2.load(_loc3, "<t_part1>LOADING</t_part1> <t_part2>THUMB</t_part2>", css);
                new com.oop.core.Watcher(_loc2._loader.bar, "_loaded", true, this, "showThumbTL", _loc2);
                _loc2.onRollOver = function ()
                {
                    this.blurOut(0, 500, "Quad", "easeOut", "rollOver");
                    this.playSnd(owner.soundTL);
                    this.addRibette();
                };
                _loc2.onRollOut = function ()
                {
                    this.blurIn(0, 500, "Quad", "easeOut", "rollOver");
                    this.removeRibette();
                };
                _loc2.onPress = function ()
                {
                    owner.nodeSelected = clip.node;
                    enabled = false;
                    owner.viewerMode();
                };
                break;
            } 
            case "address":
            {
                var _loc5 = _loc2.view.attachMovie("p_txt", "message", 1);
                var _loc4 = clip.node;
                _loc5.write.multiline = true;
                _loc5.write.autoSize = "left";
                _loc5.write.html = true;
                _loc5.write.styleSheet = css;
                _loc5.write.htmlText = _loc4;
                _loc5.write.selectable = true;
                break;
            } 
            default:
            {
                _loc2.setMargins(10, 30, 10, 30);
                _loc5 = _loc2.view.attachMovie("title_txt", "message", 1);
                this.addMessage(_loc5, "<t_part1>" + clip.title.toUpperCase() + "</t_part1>");
                _loc2.onRollOver = function ()
                {
                    this.blurOut(0, 500, "Quad", "easeOut", "rollOver");
                    this.playSnd(owner.soundTL);
                    this.addRibette();
                };
                _loc2.onRollOut = function ()
                {
                    this.blurIn(0, 500, "Quad", "easeOut", "rollOver");
                    this.removeRibette();
                };
                _loc2.onPress = function ()
                {
                    owner.nodeSelected = clip.node;
                    enabled = false;
                    owner.viewerMode();
                };
                break;
            } 
        } // End of switch
        _loc2.setBg(true);
        _loc2.setSize();
        _loc2.setPositions(1, clip.h * clip.direction, true, true);
        _loc2._visible = true;
        _loc2.view._visible = true;
        _loc2._alpha = 100;
        _loc2.view._alpha = 100;
        _loc2.colorIn(0, 500, "Quad", "easeOut");
    } // End of the function
    function viewerMode()
    {
        this.writeTopMenuDisabled();
        mode = "viewer";
        this.deleteTimeLine();
        _global.setTimeout(mainBox, "playSnd", 700, soundBL);
        var _loc8 = nodeSelected.nodeName == "image" ? (1.100000E+000) : (1.300000E+000);
        var _loc6 = nodeSelected.nodeName == "image" ? (1.100000E+000) : (1.500000E+000);
        var _loc4 = Stage.height / _loc8;
        var _loc7 = (Stage.height - _loc4) / 2;
        var _loc3 = Stage.width - musicBox.bg._width;
        var _loc5 = _loc3 / _loc6;
        var _loc9 = (_loc3 - _loc5) / 2;
        mainBox.resizeH(500, 500, "Quad", "easeOut", _loc4);
        mainBox.moveY(500, 500, "Quad", "easeOut", _loc7);
        mainBox.resizeW(1000, 500, "Quad", "easeOut", _loc5);
        mainBox.moveX(1000, 800, "Circ", "easeOut", _loc9);
        _global.setTimeout(mainBox, "setBar", 1400, true);
        menuBox.moveX(1000, 2000, "Elastic", "easeOut", musicBox._x);
        intTC = _global.setTimeout(this, "tweenContent", 2660);
        intAM = _global.setTimeout(this, "addMenu", 1400);
    } // End of the function
    function deleteTimeLine()
    {
        for (var _loc3 in timeLine)
        {
            timeLine[_loc3].enabled = false;
            timeLine[_loc3].box.enabled = false;
            _global.clearTimeout(timeLine[_loc3].control.intOnScreenTest);
            _global.clearTimeout(timeLine[_loc3].intBox);
            clearInterval(timeLine[_loc3].control.screenTest);
            mainBox.frost(timeLine[_loc3].control);
            mainBox.frost(timeLine[_loc3]);
            timeLine[_loc3].box.frost();
            delete timeLine[_loc3];
        } // end of for...in
        this.slide(false);
        mainBox.tweenView(0, "_alpha", 0, 500, "Quad", "easeOut");
        _global.setTimeout(mainBox, "clean", 700);
    } // End of the function
    function createMenuBox()
    {
        menuBox = r.attachMovie("box_mc", "menuBox", 5);
        menuBox.setShadow(shadowBoxDefault);
        menuBox._visible = false;
        menuBox.view._alpha = 0;
        menuBox.setBar(true);
        menuBox.setBg(true);
        menuBox.setMargins(10, 10, 10, 10);
        menuBox.setCloseButton(true, this, "timeLineMode", soundL);
        menuBox.close_btn.enabled = false;
        var _loc2 = Stage.height - 110 - titleBox.hDefault - musicBox.hDefault;
        if (_loc2 > 300)
        {
            _loc2 = 300;
        } // end if
        if (_loc2 < 50)
        {
            _loc2 = 50;
        } // end if
        menuBox.setSize(menuWidth, _loc2);
        menuBox.setPositions(musicBox._x, titleBox._height + 50, false, false);
        menuBox.setDefault(musicBox._x, titleBox._height + 50, menuWidth, _loc2);
    } // End of the function
    function addMenu()
    {
        menuBox.clean();
        var _loc11 = nodeSelected.nodeName;
        var _loc6 = nodeSelected.parentNode.childNodes;
        menuBox.view._alpha = 100;
        menuBox.transIn(200, 500, "Bounce", "easeInOut");
        var _loc4 = menuBox.view;
        var _loc12 = _loc4.attachMovie("title_txt", "title", 0);
        this.addMessage(_loc12, "<menu>" + nodeSelected.parentNode.attributes.title.toUpperCase() + "</menu>");
        var _loc5 = _loc4._height;
        switch (_loc11)
        {
            case "image":
            {
                var _loc10 = _loc4.attachMovie("title_txt", "section", 1);
                this.addMessage(_loc10, "<section>" + nodeSelected.parentNode.attributes.title + "</section>");
                _loc10._y = _loc5 - 3;
                _loc5 = _loc4._height + 7;
                thumbMenu = _loc4.attachMovie("box_mc", "viewer", 2);
                thumbMenu.setMargins(0, 0, 0, 0);
                thumbMenu.setSize(80, 70);
                thumbMenu._x = 0;
                thumbMenu._y = _loc5;
                _loc5 = _loc4._height;
                var _loc8 = _loc4.attachMovie("play_btn", "arrowR", 3);
                var _loc7 = _loc4.attachMovie("play_btn", "arrowL", 4);
                _loc7._rotation = -180;
                _loc8._x = menuBox.mask._width - _loc8._width;
                _loc7._x = _loc8._x - 5;
                _loc7._y = _loc5 + _loc7._height - _loc7._height / 2;
                _loc8._y = _loc5 - _loc7._height / 2;
                _loc8.owner = this;
                _loc8.onRollOver = function ()
                {
                    this.gotoAndStop("over");
                };
                _loc8.onRollOut = function ()
                {
                    this.gotoAndStop("out");
                };
                _loc8.onPress = function ()
                {
                    owner.navThumbM(1);
                    owner.tweenContent();
                };
                _loc7.owner = this;
                _loc7.onRollOver = function ()
                {
                    this.gotoAndStop("over");
                };
                _loc7.onRollOut = function ()
                {
                    this.gotoAndStop("out");
                };
                _loc7.onPress = function ()
                {
                    owner.navThumbM(-1);
                    owner.tweenContent();
                };
                _loc5 = _loc4._height + 3;
                _loc6 = nodeSelected.parentNode.parentNode.childNodes;
                this.navThumbM();
                slideShow = true;
                break;
            } 
            default:
            {
                _loc10 = _loc4.attachMovie("title_txt", "section", 1);
                this.addMessage(_loc10, "<section>" + nodeSelected.attributes.title + "</section>");
                _loc10._y = _loc5 - 3;
                _loc5 = _loc4._height + 60;
                _loc6 = nodeSelected.parentNode.childNodes;
                break;
            } 
        } // End of switch
        var _loc9 = _loc4.attachMovie("line_mc", "line" + _loc4.getNextHighestDepth(), _loc4.getNextHighestDepth());
        _loc9._width = menuBox.mask._width - 10;
        _loc9._x = (menuBox.mask._width - _loc9._width) / 2;
        _loc9._y = _loc5;
        _loc5 = _loc4._height + 2;
        for (var _loc3 = 0; _loc3 < _loc6.length; ++_loc3)
        {
            var _loc2 = _loc4.attachMovie("p_txt", "subItem" + _loc3, _loc4.getNextHighestDepth());
            _loc2.title = _loc6[_loc3].attributes.title;
            _loc2.link = _loc6[_loc3];
            _loc2.write.autoSize = "left";
            _loc2.write.styleSheet = css;
            _loc2.write.htmlText = "<mainItemList>" + _loc2.title + "</mainItemList>";
            _loc2._y = _loc5;
            _loc5 = _loc4._height - 3;
            _loc2.owner = this;
            _loc2.onRollOver = function ()
            {
                write.htmlText = "<itemListOver>" + title + "</itemListOver>";
                owner.musicBox.playSnd(owner.soundL);
            };
            _loc2.onRollOut = function ()
            {
                write.htmlText = "<mainItemList>" + title + "</mainItemList>";
            };
            _loc2.onPress = function ()
            {
                _parent.selected.onRollOut();
                _parent.selected.enabled = true;
                _parent.selected = this;
                enabled = false;
                owner.nodeSelected = link;
                _parent.section.write.htmlText = "<section>" + link.attributes.title + "</section>";
                owner.tweenContent();
            };
            if (_loc2.link == nodeSelected || _loc2.link == nodeSelected.parentNode)
            {
                _loc2.onRollOver();
                _loc2._parent.selected = _loc2;
                _loc2.enabled = false;
            } // end if
        } // end of for
    } // End of the function
    function navThumbM(direction)
    {
        directionS = direction;
        var _loc5;
        var _loc6 = nodeSelected;
        var _loc3 = nodeSelected.parentNode.childNodes;
        if (direction)
        {
            for (var _loc2 = 0; _loc2 < _loc3.length; ++_loc2)
            {
                if (nodeSelected == _loc3[_loc2])
                {
                    _loc5 = _loc3[_loc2 + direction];
                    break;
                } // end if
            } // end of for
        } // end if
        if (_loc5 == null && _loc5 == undefined)
        {
            if (direction == 1)
            {
                nodeSelected = _loc3[0];
            } // end if
            if (direction == -1)
            {
                nodeSelected = _loc3[_loc3.length - 1];
            } // end if
        }
        else
        {
            nodeSelected = _loc5;
        } // end else if
        if (nodeSelected != _loc6 || direction == undefined)
        {
            thumbMenu.frost(thumbMenu.view);
            thumbMenu.clean();
            thumbMenu._alpha = 0;
            thumbMenu.view._alpha = 100;
            thumbMenu.view._visible = true;
            thumbMenu.fade(0, 500, "Quad", "easeOut", 100);
            thumbMenu.load("thumbs/" + nodeSelected.attributes.img, "<t_part1>LOADING</t_part1> <t_part2>THUMB</t_part2>", css);
            new com.oop.core.Watcher(thumbMenu._loader.bar, "_loaded", true, this, "showThumbM");
        } // end if
    } // End of the function
    function showThumbM()
    {
        thumbMenu.view._alpha = 0;
        thumbMenu._holder._x = (thumbMenu.mask._width - thumbMenu._holder._width) / 2;
        thumbMenu._holder._y = (thumbMenu.mask._height - thumbMenu._holder._height) / 2;
        thumbMenu._holder._alpha = 100;
        thumbMenu._loader.bar.unwatch("_loaded");
        thumbMenu._loader.removeMovieClip();
        thumbMenu.transIn(0, 500, "Quad", "easeIn");
    } // End of the function
    function loadImage()
    {
        mainBox.viewer.mask.unwatch("mode");
        mainBox.load("images/" + nodeSelected.attributes.img, "<t_part1>LOADING</t_part1> <t_part2>IMAGE</t_part2>", css);
        new com.oop.core.Watcher(mainBox._loader.bar, "_loaded", true, this, "showImage");
    } // End of the function
    function showImage()
    {
        var _loc4 = mainBox.view.mask;
        mainBox._loader.bar.unwatch("_loaded");
        this.addSlideShow();
        mainBox.setMargins(0, 2, 0, 0);
        mainBox.playSnd(soundBL);
        mainBox._holder._x = (mainBox.bg._width - mainBox._left - mainBox._right - mainBox._holder._width) / 2;
        mainBox._holder._y = (mainBox.bg._height - mainBox._top - mainBox._bottom - mainBox._holder._height) / 2;
        _loc4._x = mainBox._holder._x;
        _loc4._y = mainBox._holder._y;
        _loc4._width = mainBox._holder._width;
        _loc4._height = mainBox._holder._height;
        mainBox._holder.setMask(_loc4);
        mainBox._holder._alpha = 100;
        _loc4.gotoAndPlay("open");
        if (nodeSelected.attributes.title)
        {
            if (!mainBox.view.description)
            {
                var _loc3 = mainBox.view.attachMovie("title_txt", "description", mainBox.view, 4);
                _loc3._alpha = 0;
                _loc3.write.autoSize = "right";
                _loc3.write.multiline = true;
                _loc3.write.wordWrap = true;
                _loc3.write._width = mainBox._holder._width;
                _loc3.write.styleSheet = css;
            } // end if
            _loc3.write.htmlText = "<d_part1>" + nodeSelected.attributes.title.toUpperCase() + "</d_part1> <d_part2>" + nodeSelected.attributes.description.toUpperCase() + "</d_part2>";
            var _loc6 = mainBox._holder._height + mainBox._holder._y;
            _loc3._x = mainBox._holder._x;
            _loc3._y = _loc6;
            mainBox.tween(_loc3, "_alpha", 100, 1000, "Quad", "easeIn");
        } // end if
        mainBox._holder.owner = this;
        mainBox._holder.main = mainBox;
        mainBox._holder.onRollOver = function ()
        {
            main.blurOut(0, 500, "Quad", "easeOut", "rollOver");
            main.playSnd(owner.soundTL);
            main.addRibette();
        };
        mainBox._holder.onRollOut = function ()
        {
            main.blurIn(0, 500, "Quad", "easeOut", "rollOver");
            main.removeRibette();
        };
        mainBox._holder.onPress = function ()
        {
            var _loc2 = owner.nodeSelected.attributes.link;
            getURL(_loc2, "_blank");
        };
        mainBox._holder.enabled = false;
        _global.setTimeout(mainBox, "_enabled", 1400, mainBox._holder, true);
    } // End of the function
    function tweenContent()
    {
        mainBox._loader.bar.unwatch("_loaded");
        mainBox.frost(mainBox.view);
        mainBox.colorT.remove(mainBox);
        mainBox.blurT.remove(mainBox);
        this.clearTimeouts();
        _global.clearTimeout(intSetBG);
        intSetBG = _global.setTimeout(this, "setBg", 600, 1.400000E+000, true);
        var _loc3 = nodeSelected.nodeName;
        this.writeTopMenu();
        switch (_loc3)
        {
            case "gallery":
            {
                nodeSelected = nodeSelected.childNodes[0];
                this.navThumbM();
            } 
            case "image":
            {
                mainBox.setMargins(0, 2, 0, 0);
                mainBox.view._alpha = 100;
                if (!mainBox.view.mask)
                {
                    this.loadImage();
                    mainBox._loader._alpha = 0;
                    mainBox.tween(mainBox._loader, "_alpha", 100, 1000, "Quad", "easeInOut");
                    var _loc4 = mainBox.view.attachMovie("mask_effect", "mask", 3);
                    _loc4._alpha = 0;
                }
                else
                {
                    mainBox.tween(mainBox.view.description, "_alpha", 0, 500, "Quad", "easeOut");
                    mainBox.view.mask.gotoAndPlay("close");
                    new com.oop.core.Watcher(mainBox.view.mask, "mode", "closed", this, "loadImage");
                } // end else if
                break;
            } 
            default:
            {
                mainBox.clean();
                mainBox.frost(mainBox.view);
                mainBox.setMargins(30, 40, 37, 20);
                this.addTextContent();
                break;
            } 
        } // End of switch
        menuBox.close_btn.enabled = true;
    } // End of the function
    function clearTimeouts()
    {
        _global.clearTimeout(intSS);
        _global.clearTimeout(intSI);
        _global.clearTimeout(intSB);
        _global.clearTimeout(intAM);
        _global.clearTimeout(intTC);
    } // End of the function
    function addSlideShow()
    {
        this.testSlideShow();
        slideShow_btn = r.attachMovie("p_txt", "slideShow_btn", 10);
        this.blinkSlideShow();
        slideShow_btn.msg = "slide show";
        slideShow_btn.msgS = "slide show stopped";
        slideShow_btn.title = slideShow ? (slideShow_btn.msg) : (slideShow_btn.msgS);
        this.addMessage(slideShow_btn, slideShow_btn.title);
        slideShow_btn._x = mainBox._width + mainBox._x - slideShow_btn._width - 15;
        slideShow_btn._y = mainBox._y + 10;
        slideShow_btn.owner = this;
        slideShow_btn.onRollOver = function ()
        {
            write.htmlText = "<itemListOver>" + title + "</itemListOver>";
            owner.musicBox.playSnd(owner.soundL);
        };
        slideShow_btn.onRollOut = function ()
        {
            write.htmlText = "<itemList>" + title + "</itemList>";
        };
        slideShow_btn.onPress = function ()
        {
            owner.slideShow = owner.slideShow ? (false) : (true);
            owner.addSlideShow();
        };
    } // End of the function
    function blinkSlideShow()
    {
        _global.clearTimeout(intSB);
        if (!slideShow)
        {
            slideShow_btn._alpha = slideShow_btn._alpha == 100 ? (50) : (100);
            intSB = _global.setTimeout(this, "blinkSlideShow", 700);
        } // end if
    } // End of the function
    function testSlideShow()
    {
        if (slideShow)
        {
            _global.clearTimeout(intSS);
            _global.clearTimeout(intSI);
            intSS = _global.setTimeout(this, "navThumbM", 5000, directionS || 1);
            intSI = _global.setTimeout(this, "tweenContent", 5000);
        }
        else
        {
            _global.clearTimeout(intSS);
            _global.clearTimeout(intSI);
        } // end else if
    } // End of the function
    function addTextContent()
    {
        var _loc4 = mainBox.view;
        var _loc2 = _loc4.attachMovie("p_txt", "content", 1);
        mainBox.setScroll(true);
        _loc2._alpha = 0;
        _loc2.write.autoSize = "left";
        _loc2.write._width = mainBox.mask._width;
        _loc2.write.multiline = true;
        _loc2.write.wordWrap = true;
        _loc2.write.selectable = true;
        _loc2.write.styleSheet = css;
        _loc2.write.htmlText = nodeSelected;
        if (_loc2._height < mainBox.mask._height / 2)
        {
            _loc2._y = (mainBox.mask._height - _loc2._height) / 3;
        } // end if
        mainBox.view._alpha = 100;
        var _loc3 = mainBox.view.attachMovie("shape_color", "mask", 2);
        _loc3._width = _loc2._width;
        _loc3._height = _loc2._height;
        _loc3._x = _loc2._x;
        _loc3._y = _loc2._y;
        mainBox.tween(_loc3, "_alpha", 0, 500, "Quad", "easeIn");
        _loc2._alpha = 100;
    } // End of the function
    function timeLineMode(xpos)
    {
        menuBox.close_btn.enabled = false;
        this.writeTopMenuDisabled();
        mode = "timeline";
        this.clearTimeouts();
        slideShow_btn.removeMovieClip();
        mainBox._loader.bar.unwatch("_loaded");
        mainBox.view.mask.unwatch("mode");
        mainBox.clickOnOut();
        mainBox.frost();
        mainBox.clean();
        mainBox._view._alpha = 0;
        mainBox.setScroll(false);
        menuBox.moveX(0, 300, "Quad", "easeOut", Stage.width + 5);
        _global.setTimeout(menuBox, "clean", 420);
        _global.setTimeout(menuBox, "visible", 420, false);
        mainBox.resizeW(0, 500, "Quad", "easeOut", Stage.width);
        mainBox.moveX(0, 500, "Quad", "easeOut", 0);
        _global.setTimeout(mainBox, "setBar", 700, false);
        mainBox.resizeH(500, 500, "Quad", "easeOut", mainBox.hDefault);
        mainBox.moveY(500, 500, "Quad", "easeOut", (Stage.height - mainBox.hDefault) / 2);
        _global.setTimeout(this, "addTimeLine", 1400, xpos);
    } // End of the function
    function showThumbTL(box)
    {
        box.enabled = true;
        var _loc2 = box._parent.control;
        box._loader.removeMovieClip();
        box.colorIn(0, 500, "Quad", "easeOut");
        box._holder._alpha = 100;
        box.setMargins(3, 3, 10, 3);
        box.setSize();
        box.setPositions(1, _loc2.h * _loc2.direction, true, true);
    } // End of the function
    function addMessage(clip, msg)
    {
        clip.write.autoSize = "left";
        clip.write.styleSheet = css;
        clip.write.htmlText = msg;
    } // End of the function
    function createTitleBox()
    {
        titleBox = r.attachMovie("box_mc", "titleBox", 4);
        titleBox.setMargins(10, 0, 0, 10);
        titleBox.setPositions(0, topBox.hDefault);
        titleBox.setSize(Stage.width);
        var _loc3 = "<p align=\'" + config.align + "\'><mainTitle>" + config.title + "</mainTitle><mainDescription>" + config.description + "</mainDescription></p>";
        var link = config.link;
        var _loc2 = titleBox.view.attachMovie("title_txt", "title", 1);
        _loc2.write.multiline = true;
        _loc2.write.autoSize = true;
        _loc2.write.styleSheet = css;
        _loc2.write.htmlText = _loc3;
        titleBox.setSize();
        if (config.align == "left")
        {
            titleBox._x = 0;
        }
        else if (config.align == "center")
        {
            titleBox._x = (Stage.width - titleBox._width) / 2;
        }
        else
        {
            titleBox._x = Stage.width - titleBox._width;
        } // end else if
        titleBox.transIn(200, 500, "Bounce", "easeInOut");
        titleBox.link = config.link;
        titleBox.owner = this;
        titleBox.setDefault();
        titleBox.onPress = function ()
        {
            getURL(link, "");
        };
        titleBox.onRollOver = function ()
        {
            this.blurOut(0, 500, "Quad", "easeOut");
            this.addClickOn();
            this.playSnd(owner.soundBL);
            if (owner.mode == "timeline" && owner.timeLine.mode != "transit")
            {
                owner.slide(false);
            } // end if
        };
        titleBox.onRollOut = function ()
        {
            this.blurIn(0, 500, "Quad", "easeOut");
            this.removeClickOn();
            if (owner.mode == "timeline" && owner.timeLine.mode != "transit")
            {
                owner.slide();
            } // end if
        };
    } // End of the function
    function createMusicBox()
    {
        musicBox = r.attachMovie("box_mc", "musicBox", 6);
        musicBox.setShadow(shadowBoxDefault);
        musicBox.setMargins(10, 15, 10, 10);
        musicBox.setBar(true);
        musicBox.setBg(true);
        this.addMusicPlayer(musicBox);
        musicBox.setSize();
        var _loc2 = musicPlayer.title._height + musicBox._left + musicBox._right - 5;
        var _loc4 = Stage.width - (musicBox._width + 10);
        var _loc3 = Stage.height - (_loc2 + 10 + (bottomBox.hDefault || 0));
        musicBox.setDefault(_loc4, _loc3, undefined, _loc2);
        musicBox.setPositions(_loc4 + musicBox._width / 2, _loc3);
        musicBox.setSize(0, _loc2);
        musicBox.setMargins(10, 15, 10, 10);
        this.addMusicList(musicBox);
        musicBox._alpha = 0;
        musicBox.fade(400, 300, "Quad", "easeOut", 100);
        musicBox.moveX(400, 1000, "Elastic", "easeOut");
        musicBox.resizeW(400, 500, "Circ", "easeOut");
        musicBox.transIn(800, 500, "Bounce", "easeInOut");
        var _loc5 = config.itemFinder("music").childNodes[0].attributes.link;
        var _loc6 = config.itemFinder("music").childNodes[0].attributes.title;
        music.setBar(musicPlayer.bar);
        this.loadMusic(_loc5, _loc6);
    } // End of the function
    function loadMusic(file, title)
    {
        music.loadTrack(file, title);
        musicPlayer.display.init(false, 200, css);
        musicPlayer.display.write("<display>| " + music.title + " is loading |</display>");
        new com.oop.core.Watcher(musicPlayer.bar, "_loaded", true, musicPlayer.display, "write", "<display>| " + music.title + " is playing |</display>");
    } // End of the function
    function playMusic()
    {
        music.play();
        musicPlayer.display.init(false, 200, css);
        musicPlayer.display.write("<display>| " + music.title + " is playing |</display>");
    } // End of the function
    function stopMusic()
    {
        music.stop();
        musicPlayer.display.init(true, 200, css);
        musicPlayer.display.write("<display>| " + music.title + " stopped |</display>");
    } // End of the function
    function pauseMusic()
    {
        music.pause();
        musicPlayer.display.init(true, 200, css);
        musicPlayer.display.write("<display>| " + music.title + " paused |</display>");
    } // End of the function
    function nextMusic()
    {
        var _loc3 = config.itemFinder("music").childNodes;
        for (var _loc2 = 0; _loc2 < _loc3.length; ++_loc2)
        {
            var _loc7 = _loc3[_loc2].attributes.title;
            if (_loc7 == music.title)
            {
                var _loc4 = _loc2 == _loc3.length - 1 ? (0) : (_loc2 + 1);
                var _loc5 = _loc3[_loc4].attributes.link;
                var _loc6 = _loc3[_loc4].attributes.title;
                this.loadMusic(_loc5, _loc6);
                break;
            } // end if
        } // end of for
    } // End of the function
    function prevMusic()
    {
        var _loc3 = config.itemFinder("music").childNodes;
        for (var _loc2 = 0; _loc2 < _loc3.length; ++_loc2)
        {
            var _loc7 = _loc3[_loc2].attributes.title;
            if (_loc7 == music.title)
            {
                var _loc4 = _loc2 == 0 ? (_loc3.length - 1) : (_loc2 - 1);
                var _loc5 = _loc3[_loc4].attributes.link;
                var _loc6 = _loc3[_loc4].attributes.title;
                this.loadMusic(_loc5, _loc6);
                break;
            } // end if
        } // end of for
    } // End of the function
    function setMusicTime()
    {
        var _loc4 = music.minutes;
        var _loc3 = music.seconds;
        var _loc2 = music.miliseconds;
        musicPlayer.time.write.htmlText = "<t_minutes>" + _loc4 + ":" + _loc3 + "</t_minutes> <t_seconds>" + _loc2 + "</t_seconds>";
    } // End of the function
    function addMusicPlayer(clip)
    {
        musicPlayer = clip.view.createEmptyMovieClip("mp", 1);
        var _loc10 = menuWidth - musicBox._left * 2;
        var _loc8 = musicPlayer.attachMovie("title_txt", "title", 1);
        _loc8._x = -3.500000E+000;
        _loc8.write.autoSize = "left";
        _loc8.write.styleSheet = css;
        _loc8.write.htmlText = "<t_part1>MP3</t_part1> <t_part2>PLAYER</t_part2>";
        var _loc7 = musicPlayer.attachMovie("title_txt", "time", 2);
        _loc7.write.autoSize = "left";
        _loc7.write.styleSheet = css;
        _loc7.write.htmlText = "<t_minutes>00:00</t_minutes> <t_seconds>00</t_seconds>";
        _loc7._x = _loc10 - _loc7._width;
        new com.oop.core.WatcherC(music, "position", true, this, "setMusicTime");
        var _loc5 = musicPlayer.attachMovie("loader_mc", "bar", 3);
        _loc5._y = _loc8._height + 2;
        _loc5._width = _loc10;
        var _loc11 = _loc5._height + _loc5._y + 7;
        var _loc3 = musicPlayer.attachMovie("pause_btn", "pause", 5);
        var _loc2 = musicPlayer.attachMovie("play_btn", "play", 6);
        var _loc4 = musicPlayer.attachMovie("next_btn", "pause", 7);
        var _loc6 = musicPlayer.attachMovie("prev_btn", "play", 8);
        _loc6._y = _loc4._y = _loc3._y = _loc2._y = _loc11;
        _loc2.onRollOver = _loc3.onRollOver = _loc4.onRollOver = _loc6.onRollOver = function ()
        {
            this.gotoAndStop("over");
        };
        _loc2.onRollOut = _loc3.onRollOut = _loc4.onRollOut = _loc6.onRollOut = function ()
        {
            this.gotoAndStop("out");
        };
        _loc2.owner = _loc3.owner = _loc4.owner = _loc6.owner = this;
        _loc2.onPress = function ()
        {
            owner.playMusic();
        };
        _loc3.onPress = function ()
        {
            owner.pauseMusic();
        };
        _loc4.onPress = function ()
        {
            owner.nextMusic();
        };
        _loc6.onPress = function ()
        {
            owner.prevMusic();
        };
        _loc2._x = _loc6._width + _loc6._x + 2;
        _loc3._x = _loc2._width + _loc2._x + 2;
        _loc4._x = _loc5._width - _loc4._width;
        var _loc9 = musicPlayer.attachMovie("display_mc", "display", 4);
        _loc9.setWidth(60);
        _loc9._y = _loc5._height + _loc5._y + 2;
        _loc9._x = _loc3._width + _loc3._x + 4;
    } // End of the function
    function addMusicList(clip)
    {
        musicList = clip.view.createEmptyMovieClip("ml", 2);
        musicList._y = musicPlayer._height + 10;
        var _loc5 = config.itemFinder("music").childNodes;
        for (var _loc3 = 0; _loc3 < _loc5.length; ++_loc3)
        {
            var _loc6 = musicList._height;
            var _loc2 = musicList.attachMovie("p_txt", "item" + _loc3, musicList.getNextHighestDepth());
            _loc2.title = _loc5[_loc3].attributes.title;
            _loc2.link = _loc5[_loc3].attributes.link;
            _loc2.write.autoSize = "left";
            _loc2.write.styleSheet = css;
            _loc2.write.htmlText = "<itemList>" + _loc2.title + "</itemList>";
            _loc2._y = _loc6;
            _loc2.owner = this;
            _loc2.onRollOver = function ()
            {
                owner.musicBox.playSnd(owner.soundL);
                write.htmlText = "<itemListOver>" + title + " >></itemListOver>";
            };
            _loc2.onRollOut = function ()
            {
                write.htmlText = "<itemList>" + title + "</itemList>";
            };
            _loc2.onPress = function ()
            {
                _parent.selected.onRollOut();
                _parent.selected.enabled = true;
                _parent.selected = this;
                enabled = false;
                owner.loadMusic(link, title);
            };
            if (_loc3 < _loc5.length - 1)
            {
                var _loc4 = musicList.attachMovie("line_mc", "line" + _loc3, musicList.getNextHighestDepth());
                _loc4._width = musicPlayer._width - 10;
                _loc4._x = (musicPlayer._width - _loc4._width) / 2;
                _loc4._y = _loc2._y + _loc2._height;
            } // end if
        } // end of for
    } // End of the function
    function createTopBox()
    {
        topBox = r.attachMovie("box_mc", "topBox", 7);
        topBox.setShadow(shadowBoxDefault);
        topBox.setBg(true);
        topBox.setMargins(0, 2, 0, 2);
        topBox.setPositions(0, 0);
        topBox.setSize(Stage.width, 15);
        topBox.setDefault(0, 0, Stage.width, 15);
        var _loc3 = topBox.view.attachMovie("prev_btn", "prev", 1);
        var _loc2 = topBox.view.attachMovie("next_btn", "next", 2);
        _loc2._y = _loc3._y = 2;
        _loc2._x = topBox.mask._width - _loc2._width;
        topMenu = topBox.view.attachMovie("p_txt", "menu", 3);
        topMenu.write._width = topBox.mask._width;
        topMenu.write.styleSheet = css;
        topMenu._y = 3;
        topBox._visible = true;
        topBox.view._visible = true;
        topBox.view._alpha = 100;
    } // End of the function
    function createBottomBox()
    {
        bottomBox = r.attachMovie("box_mc", "bottomBox", 8);
        bottomBox.setShadow(shadowBoxDefault);
        bottomBox.setBg(true);
        bottomBox.setMargins(0, 2, 0, 2);
        bottomBox.setPositions(0, Stage.height - 15);
        bottomBox.setSize(Stage.width, 15);
        bottomBox.setDefault(0, Stage.height - 15, Stage.width, 15);
        var _loc3 = bottomBox.view.attachMovie("prev_btn", "prev", 1);
        var _loc2 = bottomBox.view.attachMovie("next_btn", "next", 2);
        _loc2._y = _loc3._y = 2;
        _loc2._x = bottomBox.mask._width - _loc2._width;
        bottomBox._visible = true;
        bottomBox.view._visible = true;
        bottomBox.view._alpha = 100;
    } // End of the function
    function createMainBox()
    {
        mainBox = r.attachMovie("box_mc", "mainBox", 3);
        mainBox.setShadow(shadowBoxDefault);
        mainBox._alpha = 0;
        mainBox.setBar(true);
        mainBox.setBg(true);
        this.importConfigData();
        mainBox.fade(0, 300, "Quad", "easeOut", 100);
        mainBox.moveX(0, 1000, "Elastic", "easeOut", Stage.width / 2, true);
        mainBox.resizeW(0, 500, "Circ", "easeOut");
        mainBox.resizeH(0, 100, "Quad", "easeOut");
        mainBox.transIn(200, 500, "Bounce", "easeInOut");
    } // End of the function
    function importConfigData()
    {
        var _loc2 = "<t_part1>LOADING</t_part1> <t_part2>DATA</t_part2>";
        loader = mainBox.addLoader(_loc2, css);
        config.loadDatum(configFile, loader.bar);
        new com.oop.core.Watcher(config, "_loaded", true, this, "loadBgDefault");
    } // End of the function
    var menuWidth = 160;
} // End of Class

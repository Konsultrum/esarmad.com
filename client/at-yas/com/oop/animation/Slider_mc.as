class com.oop.animation.Slider_mc extends MovieClip
{
    var mode, _width, _x, speed, screen, onMouseMove, dist_stopMouse, space_null, dist_stop, direction, mouse_dist, x_stop, dist_toStop, speed_stop;
    function Slider_mc()
    {
        super();
        mode = "on";
    } // End of the function
    function end()
    {
        _x = -_width + this.width();
        speed = 0;
    } // End of the function
    function start()
    {
        _x = 0;
        speed = 0;
    } // End of the function
    function init(_acceleration, _screen)
    {
        speed = 0;
        if (_acceleration)
        {
            acceleration = _acceleration;
        } // end if
        screen = _screen == Stage || _screen == undefined ? (Stage) : (_screen);
        onMouseMove = _onMouseMove;
        onEnterFrame = _onEnterFrame;
        mode = "on";
    } // End of the function
    function stop()
    {
        delete this.onEnterFrame;
        delete this.onMouseMove;
        mode = "off";
    } // End of the function
    function xmouse()
    {
        return (screen == Stage ? (_root._xmouse) : (screen._xmouse));
    } // End of the function
    function width()
    {
        return (screen == Stage ? (Stage.width) : (screen._width));
    } // End of the function
    function setMouseData()
    {
        dist_stopMouse = this.width();
        space_null = this.width() / 3;
        dist_stop = -_width + this.width();
    } // End of the function
    function _onMouseMove()
    {
        if (_width > this.width())
        {
            this.setMouseData();
            if (this.xmouse() < space_null)
            {
                direction = 1;
                mouse_dist = this.xmouse() - space_null;
            }
            else if (this.xmouse() > this.width() - space_null)
            {
                direction = -1;
                mouse_dist = this.xmouse() - (this.width() - space_null);
            } // end else if
            speed = mouse_dist / sFactor * (acceleration * (mouse_dist / sFactor)) * direction;
        } // end if
    } // End of the function
    function _onEnterFrame()
    {
        this.setMouseData();
        if (_width < this.width())
        {
            this.start();
        }
        else if (_x < dist_stop)
        {
            this.end();
            x_stop = _x;
        }
        else
        {
            speed_stop = direction == 1 ? (Math.abs(-x_stop / speed)) : (dist_toStop / speed);
            if (dist_stopMouse > -dist_toStop && direction == -1)
            {
                _x = _x + (dist_stop - _x) / speed_stop;
            }
            else if (_x > -dist_stopMouse && direction == 1)
            {
                _x = _x + -_x / speed_stop;
            }
            else
            {
                x_stop = _x = _x + speed;
                dist_toStop = dist_stop - _x;
            } // end else if
        } // end else if
        updateAfterEvent();
    } // End of the function
    function moveTo(z)
    {
        mode = "transit";
        z = -z + this.width() / 5;
        if (z > 0)
        {
            z = 0;
        }
        else if (z < -(_width - this.width()))
        {
            z = -(_width - this.width());
        } // end else if
        function onEnterFrame()
        {
            _x = _x + (z - _x) / 20;
            if (Math.floor(_x) == Math.ceil(z) || Math.floor(_x) == Math.floor(z))
            {
                delete this.onEnterFrame;
                this.init();
            } // end if
        } // End of the function
    } // End of the function
    var acceleration = 1.000000E-001;
    var sFactor = 20;
} // End of Class

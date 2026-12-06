class com.Display extends MovieClip
{
    var msg, off, blink, interv, mask;
    function Display()
    {
        super();
        msg.write.autoSize = "left";
        msg.write.html = true;
    } // End of the function
    function init(b, n, cs)
    {
        if (cs)
        {
            msg.write.styleSheet = cs;
        } // end if
        off = false;
        blink = false || b;
        msg._visible = true;
        interv = setInterval(this, "motion", n || 500);
    } // End of the function
    function stop()
    {
        clearInterval(interv);
    } // End of the function
    function motion()
    {
        if (msg._x + msg._width < 0)
        {
            msg._x = mask._width;
        }
        else
        {
            msg._x = msg._x - 5;
        } // end else if
        if (blink)
        {
            this.addBlink();
        } // end if
    } // End of the function
    function addBlink()
    {
        if (off)
        {
            msg._visible = false;
            off = false;
        }
        else
        {
            msg._visible = true;
            off = true;
        } // end else if
    } // End of the function
    function setWidth(n)
    {
        mask._width = n;
    } // End of the function
    function write(msg)
    {
        this.msg.write.htmlText = msg;
    } // End of the function
} // End of Class

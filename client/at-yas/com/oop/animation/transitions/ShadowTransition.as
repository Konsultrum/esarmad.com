class com.oop.animation.transitions.ShadowTransition extends com.oop.animation.Animator
{
    var format, callTween;
    function ShadowTransition()
    {
        super();
        format = new Object();
        this.addFormat("_default", {distance: 0, angle: 0, blurX: 0, blurY: 0, strength: 1});
    } // End of the function
    function addFormat(n, ct)
    {
        format[n] = ct;
    } // End of the function
    function apply(clip, sP, eP)
    {
        clip.startShadowTransform = sP;
        clip.endShadowTransform = eP || sP;
    } // End of the function
    function applyF(clip, sP, eP)
    {
        clip.startShadowTransform = format[sP];
        clip.endShadowTransform = eP ? (format[eP]) : (format[sP]);
    } // End of the function
    function removeFormat(n)
    {
        delete format[n];
    } // End of the function
    function setTransform(clip, ct)
    {
        var _loc3 = new Array(0, 0);
        var _loc4 = new Array(0, 1);
        var _loc5 = new Array(0, 255);
        var _loc6 = new flash.filters.GradientGlowFilter(ct.distance, ct.angle, _loc3, _loc4, _loc5, ct.blurX, ct.blurY, ct.strength, 2, "outer", false);
        var _loc2 = new Array();
        _loc2.push(_loc6);
        clip.filters = _loc2;
    } // End of the function
    function init(clip)
    {
        this.setTransform(clip, clip.startShadowTransform);
    } // End of the function
    function remove(clip)
    {
        clip.filters = new Array();
    } // End of the function
    function start(clip, easeClass, easeFunction, time)
    {
        this.callTween(clip, this, "setTransform", this.actualParams(clip), format._default, time, easeClass, easeFunction);
    } // End of the function
    function end(clip, easeClass, easeFunction, time)
    {
        this.callTween(clip, this, "setTransform", this.actualParams(clip), clip.endShadowTransform, time, easeClass, easeFunction);
    } // End of the function
    function actualParams(clip)
    {
        var _loc1 = clip.filters[0];
        return ({distance: _loc1.distance, angle: _loc1.angle, blurX: _loc1.blurX, blurY: _loc1.blurY, strength: _loc1.strength});
    } // End of the function
} // End of Class

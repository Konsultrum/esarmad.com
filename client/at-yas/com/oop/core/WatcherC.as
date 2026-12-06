class com.oop.core.WatcherC
{
    var watchNum;
    function WatcherC(obj, prop, propMatch, path, f, arg)
    {
        obj.watchNum = ++obj.watchNum || 0;
        obj["watchPath" + obj.watchNum] = path;
        obj["watchFunction" + obj.watchNum] = f;
        obj["watchArgument" + obj.watchNum] = arg;
        obj.watch(prop, mainWatcher, propMatch);
    } // End of the function
    function mainWatcher(prop, oldVal, newVal, propMatch)
    {
        this["watchPath" + watchNum][this["watchFunction" + watchNum]](this["watchArgument" + watchNum]);
        return (newVal);
    } // End of the function
} // End of Class

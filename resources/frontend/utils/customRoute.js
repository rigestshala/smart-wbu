export default function customRoute(routeName) {
    const isReactRoute = routeName.match('_')
    if(isReactRoute && isReactRoute.index === 0) {
        let url = new URL(route(routeName.substr(1)));
        url.pathname = '_' + url.pathname;
        return url.toString();
    }
    return route(routeName);
}
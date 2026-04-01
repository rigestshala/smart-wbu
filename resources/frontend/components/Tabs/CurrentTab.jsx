import { useLocation } from "react-router-dom";

export default function CurrentTab({ tabs }) {
    const location = useLocation();
    // TODO: Elsid / When hash is empty a tab should be selected :)
    const currentTabKey = location.hash.substring(1)
    const currentTab = (currentTabKey.length > 0) ? tabs.find(t => t.key === currentTabKey) : tabs[0]

    if (!currentTab) return null;

    const CurrentTabComponent = currentTab.component
    return <CurrentTabComponent />
}
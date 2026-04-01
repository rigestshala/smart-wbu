import { useState } from "react";
import { SidebarContext } from "_@/hooks/sidebar/sidebar";
import CrossIcon from "_@/icons/CrossIcon";

export default function Sidebar() {
    
    const [mode, setMode] = useState(null);
    const [data, setData] = useState(null);
    const [isOpen, setIsOpen] = useState(true);
    
    const closeSidebar = () => {
        setMode(null);
        setData(null);
        setIsOpen(false);
    }
    
    // if (!mode) return null;
    return (
        <SidebarContext.Provider value={{mode, data, closeSidebar}}>
            {isOpen && (
                <div
                    onClick={closeSidebar}
                    className="fixed inset-0 z-30 bg-black/40"
                />
            )}

            <aside
                className={`
                    fixed top-0 right-0 z-40 h-full w-80
                    bg-sky-200 shadow-lg
                    transform transition-transform duration-300 ease-in-out
                    ${isOpen ? "translate-x-0" : "translate-x-full"}
                `}
                role="dialog" aria-hidden={!isOpen}
                >
                <button
                    onClick={closeSidebar}
                    className="
                    absolute top-3 right-3
                    rounded p-2 text-xl leading-none
                    hover:bg-sky-300
                    "
                >
                    <CrossIcon className="w-5 h-5" />
                </button>
                <div className="p-4">
                    {/* {content} */}
                </div>
            </aside>
        </SidebarContext.Provider>
    )
}
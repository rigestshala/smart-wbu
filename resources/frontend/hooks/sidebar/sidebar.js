// SidebarContext.jsx
import { createContext, useContext } from "react";
// import { SIDEBAR_MODE } from "@/utils/sidebarModes";

export const SidebarContext = createContext({})

export const useSidebarContext = () => {
    return useContext(SidebarContext);
}
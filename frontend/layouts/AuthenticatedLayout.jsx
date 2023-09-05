import { Outlet } from "react-router-dom";
import DesktopMenu from "@/components/SideMenu/DesktopMenu";

export default function AuthenticatedLayout() {
    return (
        <>
            <DesktopMenu />
            <div className="md:pl-64 @endif flex flex-col min-h-full">
                <Outlet />
            </div>
        </>
    )
}
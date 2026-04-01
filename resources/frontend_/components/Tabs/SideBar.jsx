import classNames from "classnames"
import { useNavigate, useLocation } from "react-router-dom";
export default function SideBar({ tabs }) {
    const navigate = useNavigate();
    const location = useLocation();

    const isActive = (key) => {
        return location.hash.substring(1) == key
    }
    const setCurrentTab = (key) => navigate(`#${key}`);

    return (
        <div className="overflow-hidden">
            <div className="">
                {tabs.map(({ key, label, icon }) => {
                    const Icon = icon
                    return (
                        <div key={key} className={classNames("p-2 rounded-lg cursor-pointer select-none flex justify-between items-center",
                            isActive(key) ? 'bg-zinc-50 text-red-800' : '')}
                            onClick={() => setCurrentTab(key)}>
                            <div className="flex items-center">
                                <Icon className="h-5 w-5" />
                                <div className="pl-3">{label}</div>
                            </div>
                            <div>
                                {/* @if($hasErrors)
                            @svg('icons/error-circle', 'h-5 w-5 text-red-500')
                            @else
                            <template x-if="typeof errors !== 'undefined' && errors.{{ \Str::replace('-', '_', $key) }}">
                                @svg('icons/error-circle', 'h-5 w-5 text-red-500')
                            </template>
                            @endif */}
                            </div>
                        </div>

                    )
                })}
            </div>
        </div >
    )

}
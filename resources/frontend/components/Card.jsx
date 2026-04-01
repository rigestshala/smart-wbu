export default function Card({ children, title }) {
    return (
        <div className="rounded-lg overflow-hidden shadow bg-white border">
            <div className="mt-2 pb-10">
                {title && (
                    <div className="table-title border-b">
                        <h4 className="font-bold px-4 py-3 mb-1 text-gray-600 text-base">{title}</h4>
                    </div>
                )}
                {children}
            </div>
        </div>
    )
}
import Course from "./Course.jsx";

export default function Semester({semester, order}) {

    return (
        <div className="border-2 border-dashed border-gray-400 rounded-md p-4 bg-slate-200" key={order}>
            <h2 className="text-lg font-semibold mb-1">Semester {order}</h2>

            <table className="table w-full border-collapse">
                <colgroup>
                    <col span={1} className="text-center"  width="10%"/>
                    <col span={1} className="text-left" width="40%"/>
                    <col span={1} className="text-center" width="5%"/>
                    <col span={1} className="text-center" width="5%"/>
                    <col span={1} className="text-center" width="5%"/>
                    <col span={1} className="text-center" width="5%"/>
                    <col span={1} className="text-center" width="5%"/>
                    <col span={1} className="text-center" width="5%"/>
                    <col span={1} className="text-center" width="5%"/>
                    <col span={1} className="text-center" width="5%"/>
                </colgroup>

                <thead>
                    <tr className="bg-cyan-100">
                        <th className="text-center px-2 py-2 border">Code</th>
                        <th className="text-left px-2 py-2 border">Name English / Name Albanian</th>
                        <th className="text-center px-2 py-2 border">Language</th>
                        <th className="text-center px-2 py-2 border">Type</th>
                        <th className="text-center px-2 py-2 border">Lectures</th>
                        <th className="text-center px-2 py-2 border">Seminars</th>
                        <th className="text-center px-2 py-2 border">Labs</th>
                        <th className="text-center px-2 py-2 border">Practice</th>
                        <th className="text-center px-2 py-2 border">Credit</th>
                        <th className="text-center px-2 py-2 border">ECTS</th>
                    </tr>
                </thead>
                <tbody>

                    {[...semester.courses].sort((a, b) => a.code.localeCompare(b.code)).map((courseVersion, index) => (
                       <Course courseVersion={courseVersion} index={index} key={index} />
                    ))}

                    {[...semester.elective_placeholders_list].map((courseVersion, index) => (
                        <tr key={index} className="odd:bg-sky-50 even:bg-sky-100">
                            <td className="text-center px-2 py-1 border"></td>
                            <td className="text-left border p-1">Elective Course</td>
                            <td className="text-center px-2 py-1 border"></td>
                            <td className="text-center px-2 py-1 border">{courseVersion.type}</td>
                            <td className="text-center px-2 py-1 border"></td>
                            <td className="text-center px-2 py-1 border"></td>
                            <td className="text-center px-2 py-1 border"></td>
                            <td className="text-center px-2 py-1 border"></td>
                            <td className="text-center px-2 py-1 border"></td>
                            <td className="text-center px-2 py-1 border"></td>
                        </tr>
                        )
                    )}
                </tbody>
            </table>

          {[...semester.elective_list].length > 0 && (
            <>
                <h2 className="text-lg font-semibold mt-4 mb-1">Electives</h2>
                            
                <table className="table w-full">
                        <colgroup>
                            <col span={1} className="text-center"  width="10%"/>
                            <col span={1} className="text-left" width="40%"/>
                            <col span={1} className="text-center" width="5%"/>
                            <col span={1} className="text-center" width="5%"/>
                            <col span={1} className="text-center" width="5%"/>
                            <col span={1} className="text-center" width="5%"/>
                            <col span={1} className="text-center" width="5%"/>
                            <col span={1} className="text-center" width="5%"/>
                            <col span={1} className="text-center" width="5%"/>
                            <col span={1} className="text-center" width="5%"/>
                        </colgroup>

                        <thead>
                            <tr className="bg-cyan-100">
                                <th className="text-center px-2 py-2 border">Code</th>
                                <th className="text-left px-2 py-2 border">Name English / Name Albanian</th>
                                <th className="text-center px-2 py-2 border">Language</th>
                                <th className="text-center px-2 py-2 border">Type</th>
                                <th className="text-center px-2 py-2 border">Lectures</th>
                                <th className="text-center px-2 py-2 border">Seminars</th>
                                <th className="text-center px-2 py-2 border">Labs</th>
                                <th className="text-center px-2 py-2 border">Practice</th>
                                <th className="text-center px-2 py-2 border">Credit</th>
                                <th className="text-center px-2 py-2 border">ECTS</th>
                            </tr>
                        </thead>
                        <tbody>
                            {[...semester.elective_list].sort((a, b) => a.code.localeCompare(b.code)).map((courseVersion, index) => (
                                <Course courseVersion={courseVersion} index={index} key={index} />
                            ))}
                        </tbody>
                </table>
            </>
          )}

        </div>
    );
}
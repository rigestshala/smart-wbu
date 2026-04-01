import { getStudyPrograms } from "_@/api/curricula/study-programs";
import { useState, useMemo } from "react";
import { Link } from "react-router-dom";

function classNames(...classes) {
    return classes.filter(Boolean).join(' ')
}

export default function Index(){
    
    const {data: studyPrograms, isLoading} = getStudyPrograms();

    const [searchQuery, setSearchQuery] = useState('');

    const textColors = ['text-red-800', 'text-green-800', 'text-blue-800', 'text-yellow-800', 'text-pink-800', 'text-purple-800'];
    const bgColors = ['bg-red-100', 'bg-green-100', 'bg-blue-100', 'bg-yellow-100', 'bg-pink-100', 'bg-purple-100'];
    const hoverBgColors = ['hover:bg-red-200', 'hover:bg-green-200', 'hover:bg-blue-200', 'hover:bg-yellow-200', 'hover:bg-pink-200', 'hover:bg-purple-200'];

    const filteredStudyPrograms = useMemo( () => {
        if(searchQuery.length < 3) return studyPrograms;

        return studyPrograms.filter((studyProgram) => studyProgram.name_en.toLowerCase().includes(searchQuery.toLowerCase()))
    }, [studyPrograms, searchQuery]);

    if(isLoading) return 'loading...';

    return (
        <div className="flex flex-col gap-4 mt-4">
            <div className="sm:flex sm:items-center">
                <div className="sm:flex-auto">
                    <h1 className="text-xl font-semibold text-gray-900">Curricula</h1>
                    <p className="mt-1 text-sm text-gray-700">View and edit all the curriculas</p>
                </div>
            </div>
            <div>
                <input placeholder="Search here"
                    value={searchQuery}
                    onChange={(e) => setSearchQuery(e.target.value)}
                    className="border border-gray-300 rounded-md px-2 py-1 w-full"
                />
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                {filteredStudyPrograms.map((studyProgram) => (
                    <div key={studyProgram.id} className="bg-white rounded-lg shadow-md p-4">
                        <div className="flex flex-col gap-0.5">
                            <h2 className="text-lg font-semibold">{studyProgram.name_en}</h2>
                            <p className="text-gray-600">{studyProgram.name}</p>
                        </div>

                        <div className="flex flex-wrap text-xs gap-2 my-2">
                            <div className="flex">
                                <div className="bg-indigo-100 text-indigo-400 rounded-full px-2 py-1">{studyProgram.department.name_en}</div>
                            </div>
                            <div className="flex">
                                <div className="bg-sky-100 rounded-full px-2 py-1 text-sky-400">{studyProgram.ects_total} ECTS</div>
                            </div>
                        </div>

                        <div className="text-sm flex flex-col gap-1">

                            <div className="flex gap-2">
                                <span className="text-gray-800">Qualification Level:</span>
                                <p className="text-gray-600">{studyProgram.qualification_level}</p>
                            </div>
                            <div className="flex gap-2">
                                <span className="text-gray-800">Study Language:</span>
                                <p className="text-gray-600 capitalize">{studyProgram.language}</p>
                            </div>
                        </div>

                        <div className="mt-2 border-t pt-2">
                            <div className="text-gray-800 mb-2">Versions</div>
                            {studyProgram.curriculums.map((curriculum, key) => (
                                <Link to={`/${studyProgram.id}/${curriculum.id}`} key={key} className={classNames('px-2 py-1 rounded', bgColors[key], textColors[key], hoverBgColors[key])}>
                                    {curriculum.start_year}
                                </Link>
                            ))}
                        </div>
                    </div>
                ))}
            </div>
        </div>
    );
}
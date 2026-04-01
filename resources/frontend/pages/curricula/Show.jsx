import { useState, useMemo } from "react";
import { useParams } from 'react-router-dom';
import Semester from "_@/models/Semester";
import SemesterComponent from "_@/components/curricula/Semester";

import { getCurriculum } from "_@/api/curricula/curriculum";
import { getAssignments } from "_@/api/curricula/assignments";

import { AssignmentContext } from "_@/hooks/curricula/assignment";
import { FilterContext } from "_@/hooks/curricula/filter";
import { getStudyPrograms } from "_@/api/curricula/study-programs";

function classNames(...classes) {
    return classes.filter(Boolean).join(' ')
}

export default function Show(){
    
    // const { curriculumId } = useParams();
    const { studyProgramId, curriculumId } = useParams();

    const [semestersToShow, setSemestersToShow] = useState("all");
    const [yearsToShow, setYearsToShow] = useState("all");

    const {data: studyPrograms, isLoading: studyProgramsLoading} = getStudyPrograms();
    const {data: curriculum, isLoading: curriculumLoading} = getCurriculum(curriculumId);
    const {data: assignments, mutate: mutateAssignments, isLoading: assignmentsLoading} = getAssignments();

    const availableCurricula = useMemo(() => {
        return studyPrograms?.find((sp) => sp.id === parseInt(studyProgramId))?.curriculums || []
    }, [studyProgramId, studyPrograms])

    const semesters = useMemo(() => {
        if(!curriculum) return [];

        const semesterCourses = Object.groupBy(curriculum?.courses?.filter(c => c.pivot.elective === false), ({pivot}) => pivot.semester);
        const electivePlaceholders = Object.groupBy(curriculum?.electives || [], ({semester}) => semester);
        const electiveSemesterCourses = Object.groupBy(curriculum?.courses?.filter(c => c.pivot.elective === true), ({pivot}) => pivot.semester);

        const _semesters = new Array(curriculum?.semesters).fill(null).map((_, key) => {
            const _s = new Semester();

            _s.init(semesterCourses[key + 1], electivePlaceholders[key + 1] , electiveSemesterCourses[key + 1]);
            return _s;
        });

        return _semesters
    }, [curriculum]);

    if(studyProgramsLoading || curriculumLoading || assignmentsLoading) return 'Loading...';

    return (
        <FilterContext.Provider value={{semestersToShow, yearsToShow}}>
            <AssignmentContext.Provider value={{assignments, mutateAssignments}}>
                <div className="flex flex-col gap-4 mt-4">
                    <div>
                        <h1 className="text-xl font-semibold text-gray-900">Curricula for {curriculum?.study_program?.name_en}</h1>
                        <p className="mt-1 text-sm text-gray-700">View and edit all the curriculas for {curriculum?.study_program?.name_en}</p>
                    </div>

                    <ul className="border-b-4 border-gray-200 w-full flex">
                        {availableCurricula.map(curriculum => (
                            <li key={curriculum.id} className={classNames("font-medium py-2 px-5 transition-colors hover:bg-gray-100 cursor-pointer border-b-4 -mb-1", parseInt(curriculumId) === curriculum.id && 'border-primary')}>
                                {curriculum.start_year}
                            </li>
                        ))}
                    </ul>

                    <div>
                        <table className="w-full border">
                            <tbody>
                                <tr>
                                    <td className="border p-2 text-center font-semibold">All Students: {curriculum?.all_students ?? 0}</td>
                                    <td className="border p-2 text-center font-semibold">Ongoing Students: {curriculum?.students_by_status?.ongoing ?? 0}</td>
                                    <td className="border p-2 text-center font-semibold">Graduated Students: {curriculum?.students_by_status?.graduated ?? 0}</td>
                                    <td className="border p-2 text-center font-semibold">Terminated Students: {curriculum?.students_by_status?.terminated ?? 0}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div className="flex gap-4 justify-between">
                        <div>
                            {/* <select value={semestersToShow} onChange={(e) => setSemestersToShow(e.target.value)}>
                                <option value="all"></option>
                                <option value="even">Fall Semesters</option>
                                <option value="odd">Spring Semesters</option>
                            </select> */}
                        </div>
                        <div className="flex gap-4">
                            <select value={semestersToShow} onChange={(e) => setSemestersToShow(e.target.value)}>
                                <option value="all">All Semesters</option>
                                <option value="even">Fall Semesters</option>
                                <option value="odd">Spring Semesters</option>
                            </select>

                            <select value={yearsToShow} onChange={(e) => setYearsToShow(e.target.value)}>
                                <option value="all">All Years</option>
                                {new Array(Math.ceil(semesters.length / 2)).fill(0).map((_, i) => (
                                    <option key={i} value={i + 1}>{i + 1} Year</option>
                                ))}
                            </select>
                        </div>

                    </div>

                    <div className="flex flex-col gap-12">
                        {semesters.map((semester, index) => {
                            if(semestersToShow === 'even' && index % 2 !== 0) return null;
                            if(semestersToShow === 'odd' && index % 2 === 0) return null;
                            if(yearsToShow !== 'all' && Math.ceil((index + 1) / 2) !== parseInt(yearsToShow)) return null;

                            return <SemesterComponent semester={semester} order={index + 1} key={index}/>;
                        })}
                    </div>
                </div>
            </AssignmentContext.Provider>
        </FilterContext.Provider>
    );
}
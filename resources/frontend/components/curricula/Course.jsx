
import CourseSection from "./CourseSection";
import { useAssignmentContext } from "_@/hooks/curricula/assignment";
import TrashIcon from "_@/icons/TrashIcon";
import PlusIcon from "_@/icons/PlusIcon";
import CheckIcon from "_@/icons/CheckIcon";
import {removeCourse as removeCourseApi, createCourse as createCourseApi} from '_@/api/curricula/assignments';
import classNames from "classnames";
import { toast } from "react-toastify";
import { useMemo, useState } from "react";
import Select from "react-select";

export default function Course({courseVersion, index}) {
    const {assignments: {lecturers, assignedCourses, studentCounts}, mutateAssignments} = useAssignmentContext();

    const [personnel, setPersonnel] = useState('');
    const [role, setRole] = useState('lecturer');

    const lecturerOptions = lecturers.map(l => ({
        value: l.email,
        label: l.email
    }));

    const roleOptions = [
        { value: 'lecturer', label: 'Lecturer' },
        { value: 'assistant', label: 'Assistant' }
    ];

    const canSubmitCourse = useMemo(() => {
        return personnel && role;
    }, [personnel, role]);

    const createCourse = async () => {
        if (!canSubmitCourse) return;

        try {
            const response = await createCourseApi(courseVersion.id, personnel, role);

            if (!response.ok) {
                throw new Error('Request failed');
            }

            mutateAssignments();
            setPersonnel('');
            setRole('lecturer');
            toast.success('Section successfully created!');
        } catch (error) {
            console.log(error);
            toast.error('Error creating section!');
        }
    };

    const groupedSections = Object.groupBy(assignedCourses[courseVersion.id]||[], (a) => a.section_order);

    const canRemoveCourse = (section) => {
        const course = section[0];
        const studentCount = studentCounts[course.version_id]?.[course.course_id]
        return studentCount === 0 || studentCount === undefined;
    }

    const removeCourse = async (section) => {
        if (!canRemoveCourse(section)) return;

        const course = section[0];
        try {
            const response = await removeCourseApi(course.course_id)

            if (!response.ok) {
                throw new Error('Request failed');
            }

            mutateAssignments();
            toast.success('Course successfully removed!');
        } catch (error) {
            console.log(error)
            toast.error('Course could not be removed!');
        }
    }
    return (
         <>
            <tr key={index} className="odd:bg-sky-50 even:bg-sky-100">
                <td className="text-center px-2 border bg-amber-200">
                    <div className="flex flex-col gap-0.5 p-1">
                        <div className="text-center font-bold">{courseVersion.code}</div>
                        <div className="text-center text-xs text-gray-500">(ver. {courseVersion.start_year})</div>
                    </div>
                </td>
                <td className="text-left border p-0">
                    <div className="w-full divide-y">
                        <div className="text-left p-1">{courseVersion.name}</div>
                        <div className="text-left p-1">{courseVersion.name_en}</div>
                    </div>
                </td>
                <td className="text-center px-2 py-1 border capitalize">{courseVersion.language}</td>
                <td className="text-center px-2 py-1 border">{courseVersion.pivot?.type}</td>
                <td className="text-center px-2 py-1 border">{courseVersion.lecture_hour_per_week * 15}</td>
                <td className="text-center px-2 py-1 border">{courseVersion.seminar_hour_per_week * 15}</td>
                <td className="text-center px-2 py-1 border">{courseVersion.lab_hour_per_week * 15}</td>
                <td className="text-center px-2 py-1 border">{courseVersion.practice_hour_per_week * 15}</td>
                <td className="text-center px-2 py-1 border">{courseVersion.credit}</td>
                <td className="text-center px-2 py-1 border">{courseVersion.ects}</td>
            </tr>

            <tr>
                <td colSpan="10" className="text-center py-2 bg-blue-200 gap-2">
                    <div className="pl-[10%] flex w-full">
                        <div className="flex flex-col gap-2 w-full">
                            {Object.entries(groupedSections).map(([order, section]) => (
                                <div className="flex gap-2 w-full" key={order}>
                                    <button className={
                                        classNames(
                                            "h-full p-4 bg-sky-100 flex justify-center items-center group",
                                            canRemoveCourse(section) ? 'cursor-pointer text-red-400 group-hover:text-red-600' : 'text-gray-400 cursor-not-allowed'
                                        )}
                                        onClick={() => removeCourse(section)}>
                                        <TrashIcon className="h-6 w-6" />
                                    </button>

                                    <div className="flex flex-col px-2 gap-2 w-full">
                                        <CourseSection section={section} />
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                    <div className="pl-[10%] flex w-full mt-2 pr-2">
                        <div className="bg-sky-100 p-4 flex items-center justify-center w-full">
                            {/* <PlusIcon className="h-6 w-6 text-green-400 hover:text-green-600 transition-color" /> Add Section */}
                                <div className="bg-sky-100 p-2 flex items-center gap-2 w-full">
                            <PlusIcon className="h-6 w-6 text-green-400 flex-shrink-0" />
                            <span className="text-sm font-medium flex-shrink-0">Add Section:</span>
                            <div className="flex-1 min-w-[200px]">
                                <Select
                                    options={lecturerOptions}
                                    onChange={option => setPersonnel(option?.value ?? '')}
                                    placeholder="Select lecturer..."
                                    value={lecturerOptions.find(o => o.value === personnel) || null}
                                />
                            </div>
                            <div className="w-[140px]">
                                <Select
                                    options={roleOptions}
                                    onChange={option => setRole(option?.value ?? 'lecturer')}
                                    value={roleOptions.find(o => o.value === role)}
                                />
                            </div>
                            {canSubmitCourse && (
                                <button type="button" onClick={createCourse} className="text-green-500 cursor-pointer flex-shrink-0">
                                    <CheckIcon className="w-6 h-6" />
                                </button>
                            )}
                            </div>
                        </div>
                    </div>

                </td>
            </tr>
        </>
    )
}
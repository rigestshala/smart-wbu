import { useAssignmentContext } from "_@/hooks/curricula/assignment";
import CrossIcon from "_@/icons/CrossIcon.jsx";
import CheckIcon from "_@/icons/CheckIcon.jsx";
import { useMemo, useState } from "react";
import Select from "react-select";
import { addAssignment as addAssignmentApi, removeAssignment as removeAssignmentApi, setSurveyable as setSurveyableApi } from "_@/api/curricula/assignments.js";
import { toast } from 'react-toastify';
import classNames from "classnames";

export default function CourseSection({section}) {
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

    const studentCount = useMemo(() => {
        return studentCounts[section[0].version_id]?.[section[0].course_id]?.student_count || 0;
    }, [section, studentCounts]);

    const sortedSection = useMemo(() => {
        return section.sort((a, b) => {
            if (a.role_type === 'lecturer' && b.role_type !== 'lecturer') {
                return -1; 
            }
            if (a.role_type !== 'lecturer' && b.role_type === 'lecturer') {
                return 1;
            }

            return (a.email || '').localeCompare(b.email || '');
        }
    )}, [section]);

    const sortedSectionWithNewEntry = useMemo(() => {
        const hasNewEntry = sortedSection.some(assignment => assignment.personnel_id === null);
        if (hasNewEntry) return sortedSection;

        return [...sortedSection, {code: 'ABC 123', section_order: 'A', email: null,  personnel_id: null, role_type: null }];

    }, [sortedSection])

    const canSubmitAssignment = useMemo(() => {
        return personnel && role;
    }, [personnel, role]);

    const addAssignment = async () => {
        if (!canSubmitAssignment) return;

        try {
            const response = await addAssignmentApi(section[0].course_id, personnel, role)

            if (!response.ok) {
                throw new Error('Request failed');
            }

            mutateAssignments();
            toast.success('Assignment successfully added!');
        } catch (error) {
            toast.error('Error adding assignment!');
        }
    }

    const canRemoveAssignment = useMemo(() => {
        return true;
    })
    const removeAssignment = async (assignment_id) => {
        if (!canRemoveAssignment) return;
 
        try {
            const response = await removeAssignmentApi(assignment_id)

            if (!response.ok) {
                throw new Error('Request failed');
            }

            mutateAssignments();
            toast.success('Assignment successfully removed!');
        } catch (error) {
            toast.error('Error adding assignment!');
        }
    }

    const toggleSurveyable = async (assignment_id, currentValue) => {

        try {
            const response = await setSurveyableApi(assignment_id, !currentValue);

            if (!response.ok) {
                throw new Error('Request failed');
            }

            mutateAssignments();
            toast.success('Survey status updated!');
        } catch (error) {
            toast.error('Error updating survey status!');
        }
    }

    return (
        <table className="w-full">
            <colgroup>
                <col span={1} className="text-center"  width="10%"/>
                <col span={1} className="text-center"  width="10%"/>
                <col span={1} className="text-center" width="5%"/>
                <col span={1} className="text-center" width="35%"/>
                <col span={1} className="text-left" width="20%"/>
                <col span={1} className="text-center" width="15%"/>
                <col span={1} className="text-center" width="5%"/>
            </colgroup>
            <thead>
                <tr className="bg-sky-400">
                    <th className="text-center px-2 py-1">Code</th>
                    <th className="text-center px-2 py-1">Section</th>
                    <th className="text-left px-2 py-1">Students</th>
                    <th className="text-left px-2 py-1">Personnel</th>
                    <th className="text-left px-2 py-1">Role</th>
                    <th className="px-2 py-1">Survey</th>
                    <th className="px-2 py-1">Action</th>
                </tr>
            </thead>
            <tbody>
                {sortedSectionWithNewEntry.map((assignment, index) => {
                    return (
                    <tr key={index} className="odd:bg-sky-50 even:bg-sky-100">
                        {index === 0 && (
                            <>
                            <td rowSpan={sortedSectionWithNewEntry.length} className="text-center px-2 py-1">{assignment.code}</td>
                            <td rowSpan={sortedSectionWithNewEntry.length} className="text-center px-2 py-1">{assignment.section_order}</td>
                            <td rowSpan={sortedSectionWithNewEntry.length} className="text-center px-2 py-1">{studentCount}</td>
                            </>
                        )}  
                        <td className="text-left px-2 py-1">
                            {assignment.email 
                                ? assignment.email
                                : (
                                    <Select options={lecturerOptions} onChange={option => setPersonnel(option.value ?? null)}/>
                                )
                            }
                        </td>
                        <td className="text-left px-2 py-1 capitalize">{
                            assignment.role_type 
                                ? assignment.role_type
                                : (
                                    <Select options={roleOptions} onChange={option => setRole(option.value ?? null)}/>
                                )
                            }
                        </td>
                        <td>
                            <div className="flex justify-center items-center">
                                {assignment.personnel_id !== null && (
                                    <input
                                        name={`surveyable_${assignment.assignment_id}`}
                                        type="checkbox"
                                        checked={assignment.survey || false}
                                        onChange={() => toggleSurveyable(assignment.assignment_id, assignment.survey)}
                                    />
                                )}
                            </div>
                        </td>
                        <td className="text-left px-2 py-1">
                            <div className="flex justify-center items-center">
                                {assignment.personnel_id === null && canSubmitAssignment && (
                                    <button type="button" onClick={addAssignment} className="text-green-500 cursor-pointer">
                                            <CheckIcon className="w-5 h-5" />
                                    </button>
                                )}
                                {assignment.personnel_id !== null && (studentCount === 0 || sortedSectionWithNewEntry.length > 1) && (
                                    <button type="button" onClick={() => removeAssignment(assignment.assignment_id)} className={classNames("text-red-500", canRemoveAssignment ? "cursor-pointer" : "opacity-50 cursor-not-allowed")}>
                                        <CrossIcon className="w-5 h-5 text-red-500" />
                                    </button>
                                )}
                            </div>
                        </td>
                    </tr>
                    )
                })}
            </tbody>
        </table>
    )
}
import useSWRImmutable from 'swr/immutable'

export const getAssignments = () => {
    const url = 'https://smart.wbu.edu.al/api/curricula/assignments';

    const { data, mutate, error, isLoading } = useSWRImmutable(url, fetcher)

    return {
        data,
        mutate,
        isLoading,
        isError: error
    }
}

export const addAssignment = async (course_id, personnel_email, role_type) => {
    const url = 'https://smart.wbu.edu.al/api/curricula/assignments';
    
    return fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        },
        body: JSON.stringify({
            course_id: course_id,
            personnel_email: personnel_email,
            role_type: role_type
        })
    })
}

export const removeAssignment = async (assignment_id) => {
    const url = 'https://smart.wbu.edu.al/api/curricula/assignments';
    
    return fetch(url, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        },
        body: JSON.stringify({
            assignment_id
        })
    })
}

export const removeCourse = async (course_id) => {
    const url = 'https://smart.wbu.edu.al/api/curricula/course';

    return fetch(url, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        },
        body: JSON.stringify({
            course_id
        })
    })

}

export const setSurveyable = async (assignment_id, surveyable) => {
    const url = 'https://smart.wbu.edu.al/api/curricula/surveyable';

    return fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        },
        body: JSON.stringify({
            assignment_id,
            surveyable
        })
    })
}

export const createCourse = async (course_version_id, personnel_email, role_type) => {
   const url = 'https://smart.wbu.edu.al/api/curricula/course';

   return fetch(url, {
       method: 'POST',
       headers: {
           'Content-Type': 'application/json',
           'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
       },
       body: JSON.stringify({
           course_version_id,
           personnel_email,
           role_type
       })
   })
}
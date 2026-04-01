import useSWRImmutable from 'swr/immutable'

export const getStudyPrograms = () => {
    const url = 'https://smart.wbu.edu.al/api/curricula/study-programs';

    const { data, error, isLoading } = useSWRImmutable(url, fetcher)

    return {
        data,
        isLoading,
        isError: error
    }
}

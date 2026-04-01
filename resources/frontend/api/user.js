import useSWRImmutable from 'swr/immutable'

export const getAuthUser = () => {
    const url = route('api.auth.user')
    const { data, error, isLoading } = useSWRImmutable(url, fetcher)

    return {
        data,
        isLoading,
        isError: error
    }
}
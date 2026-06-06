<form
    method="GET"
    action="{{ route('supervisor.monitoring.rkh') }}"
    class="
        rounded-3xl
        border
        border-default
        bg-surface
        p-5
        shadow-soft
    "
>

    <div
        class="
            flex
            flex-col
            gap-4
            xl:flex-row
        "
    >

        {{-- SEARCH --}}
        <div class="flex-1">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari sales atau instansi..."
                class="
                    w-full
                    rounded-2xl
                    border
                    border-default
                    bg-surface
                    px-4
                    py-3
                "
            >

        </div>

        {{-- APPROVAL --}}
        <select
            name="approval_status"
            class="
                rounded-2xl
                border
                border-default
                bg-surface
                px-4
                py-3
            "
        >

            <option value="">
                Semua Approval
            </option>

            <option value="PENDING">
                Pending
            </option>

            <option value="APPROVED">
                Approved
            </option>

            <option value="REVISION">
                Revision
            </option>

            <option value="REJECTED">
                Rejected
            </option>

        </select>

        {{-- PROSES --}}
        <select
            name="status_proses"
            class="
                rounded-2xl
                border
                border-default
                bg-surface
                px-4
                py-3
            "
        >

            <option value="">
                Semua Proses
            </option>

            <option value="TERJADWAL">
                Terjadwal
            </option>

            <option value="PROSES">
                Proses
            </option>

            <option value="SELESAI">
                Selesai
            </option>

            <option value="JADWAL_ULANG">
                Jadwal Ulang
            </option>

        </select>

        <button
            type="submit"
            class="
                rounded-2xl
                px-6
                py-3
                font-medium
                btn-primary
            "
        >
            Filter
        </button>

    </div>

</form>
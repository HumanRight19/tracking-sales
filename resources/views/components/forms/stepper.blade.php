<div
    x-data="{
        step: 1,
        totalStep: 3,

        nextStep() {
            if (this.step < this.totalStep) {
                this.step++
            }
        },

        prevStep() {
            if (this.step > 1) {
                this.step--
            }
        }
    }"
    class="space-y-6"
>

    {{ $slot }}

</div>
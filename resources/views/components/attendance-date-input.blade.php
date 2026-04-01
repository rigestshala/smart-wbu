<div
  x-data="{ fp: null, previousValue: '' }"
  x-init="
  $nextTick(() => {
      hour = parseInt($refs.datetime.getAttribute('data-hour'));

      fp = flatpickr($refs.datetimewidget, {
        wrap: true,
        enableTime: true,
        altInput: true,               
        altFormat: 'M d, Y H:i',
        dateFormat: 'Y-m-d H:i:S',
        defaultDate: sessions['{{ $attributes['hour_type'] }}'][hour]?.datetime ?? null,
        time_24hr: true,
        onOpen: function(selectedDates, dateStr, instance) {

          $data.previousValue = instance.input.value;
        },
        onReady: function(selectedDates, dateStr, instance) {
          // Container for buttons
          const btnContainer = document.createElement('div');
          btnContainer.classList.add('border-t', 'flex', 'justify-between', 'p-2', 'space-x-2',);

          const hour = parseInt(instance.input.getAttribute('data-hour'));

          // Save button
          const saveBtn = document.createElement('button');
          saveBtn.textContent = 'Save';
          saveBtn.className = 'flex-1 px-2 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded';
          saveBtn.addEventListener('click', () => {
            console.log('Saved:', instance.input.value);
            sessions['{{ $attributes['hour_type'] }}'][hour].datetime = instance.input.value;
            instance.close();
          });

          // Reset button
          const resetBtn = document.createElement('button');
          resetBtn.textContent = 'Reset';
          resetBtn.className = 'flex-1 px-2 py-1 bg-yellow-400 hover:bg-yellow-500 text-xs font-semibold rounded';
          resetBtn.addEventListener('click', () => {
            sessions['{{ $attributes['hour_type'] }}'][hour].datetime = instance.input.value;
            instance.setDate($data.previousValue, true); // revert to previous value
          });

          // Clear button
          const clearBtn = document.createElement('button');
          clearBtn.textContent = 'Clear';
          clearBtn.className = 'flex-1 px-2 py-1 bg-red-500 hover:bg-red-600 text-white text-xs font-semibold rounded';
          clearBtn.addEventListener('click', () => {
            sessions['{{ $attributes['hour_type'] }}'][hour].datetime = '';
            instance.clear();
          });

          btnContainer.appendChild(saveBtn);
          btnContainer.appendChild(resetBtn);
          btnContainer.appendChild(clearBtn);

          instance.calendarContainer.appendChild(btnContainer);

          //instance.setDate(sessions['{{ $attributes['hour_type'] }}'][hour].datetime, true);
        }
      });
  });
  "
  x-ref="datetimewidget"
  class="flatpickr container mx-auto"
  
>
  <div class="flex align-middle align-content-center border-transparent">
    <input
      x-ref="datetime"
      type="text"
      data-input
      placeholder="Date and Time"
      class="text-xs block w-full border-none"
      x-model="sessions['{{ $attributes['hour_type'] }}'][hour].datetime"
      x-bind:data-hour="hour"
      >
    <button
      class="flex items-center justify-center w-10 input-button cursor-pointer rounded-r-md bg-transparent border-l"
      title="clear"
      data-clear
    >
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5 text-red-400">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
      </svg>
    </button>
  </div>
</div>
